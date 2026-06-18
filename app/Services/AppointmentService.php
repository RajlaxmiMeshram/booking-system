<?php
namespace App\Services;

use App\Models\Appointment;
use App\Models\Staff;
use App\Models\Service;
use App\Models\Branch;
use App\Jobs\SendWhatsAppMessage;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AppointmentService
{
    public function getAvailableSlots(
        Branch $branch,
        Service $service,
        Staff $staff,
        Carbon $date
    ): Collection {
        $duration = $service->getTotalDuration();
        $dayName = strtolower($date->format('D'));
        $hours = $branch->getWorkingHoursForDay($dayName);

        if (!$hours || ($hours['closed'] ?? false)) return collect();

        $slots = collect();
        $current = Carbon::parse($date->toDateString() . ' ' . $hours['open']);
        $close = Carbon::parse($date->toDateString() . ' ' . $hours['close']);

        while ($current->copy()->addMinutes($duration)->lte($close)) {
            $end = $current->copy()->addMinutes($duration);
            if ($staff->isAvailableAt($current, $end)) {
                $slots->push([
                    'time' => $current->format('H:i'),
                    'datetime' => $current->toISOString(),
                    'display' => $current->format('g:i A'),
                ]);
            }
            $current->addMinutes($branch->slot_duration);
        }
        return $slots;
    }

    public function book(array $data): Appointment
    {
        $service = Service::findOrFail($data['service_id']);
        $startsAt = Carbon::parse($data['starts_at']);
        $endsAt = $startsAt->copy()->addMinutes($service->getTotalDuration());

        $staff = Staff::findOrFail($data['staff_id']);
        if (!$staff->isAvailableAt($startsAt, $endsAt)) {
            throw new \Exception('Selected time slot is no longer available.');
        }

        $price = $data['price'] ?? $service->price;
        $discount = $data['discount'] ?? 0;

        $appointment = Appointment::create([
            ...$data,
            'ends_at' => $endsAt,
            'price' => $price,
            'discount' => $discount,
            'total' => $price - $discount,
            'status' => 'confirmed',
            'confirmed_at' => now(),
        ]);

        // Send WhatsApp confirmation
        SendWhatsAppMessage::dispatch($appointment, 'booking_confirm');

        return $appointment;
    }

    public function reschedule(Appointment $appointment, Carbon $newStartsAt): Appointment
    {
        $service = $appointment->service;
        $newEndsAt = $newStartsAt->copy()->addMinutes($service->getTotalDuration());

        if (!$appointment->staff->isAvailableAt($newStartsAt, $newEndsAt, $appointment->id)) {
            throw new \Exception('New time slot is not available.');
        }

        $old = $appointment->replicate();
        $old->push();

        $appointment->update([
            'starts_at' => $newStartsAt,
            'ends_at' => $newEndsAt,
            'status' => 'confirmed',
            'reminder_24h_sent' => false,
            'reminder_1h_sent' => false,
            'rescheduled_from' => $old->id,
        ]);

        SendWhatsAppMessage::dispatch($appointment->fresh(), 'reschedule');

        return $appointment->fresh();
    }

    public function cancel(Appointment $appointment, string $reason, int $cancelledBy): void
    {
        $appointment->update([
            'status' => 'cancelled',
            'cancellation_reason' => $reason,
            'cancelled_by' => $cancelledBy,
            'cancelled_at' => now(),
        ]);

        if ($appointment->payment_status === 'paid' && $appointment->payment_amount > 0) {
            $this->processRefund($appointment);
        }

        SendWhatsAppMessage::dispatch($appointment, 'cancellation');
    }

    protected function processRefund(Appointment $appointment): void
    {
        try {
            if ($appointment->payment_gateway === 'stripe') {
                \Stripe\Stripe::setApiKey(config('services.stripe.secret'));
                \Stripe\Refund::create([
                    'payment_intent' => $appointment->payment_transaction_id,
                ]);
                
                $appointment->update([
                    'payment_status' => 'refunded'
                ]);
            } elseif ($appointment->payment_gateway === 'razorpay') {
                $api = new \Razorpay\Api\Api(
                    config('services.razorpay.key'),
                    config('services.razorpay.secret')
                );
                $api->refund->create([
                    'payment_id' => $appointment->payment_transaction_id,
                    'amount' => intval($appointment->payment_amount * 100),
                ]);

                $appointment->update([
                    'payment_status' => 'refunded'
                ]);
            }
        } catch (\Exception $e) {
            logger()->error('Refund failed for appointment ' . $appointment->id . ': ' . $e->getMessage());
            $appointment->update([
                'payment_status' => 'refund_failed'
            ]);
            throw new \Exception('Payment refund failed: ' . $e->getMessage());
        }
    }

    public function getCalendarEvents(Branch $branch, Carbon $start, Carbon $end): array
    {
        return Appointment::with(['customer','service','staff'])
            ->where('branch_id', $branch->id)
            ->where('starts_at', '>=', $start)
            ->where('ends_at', '<=', $end)
            ->whereNotIn('status', ['cancelled'])
            ->get()
            ->map(fn($apt) => [
                'id' => $apt->id,
                'title' => "{$apt->customer->full_name} — {$apt->service->name}",
                'start' => $apt->starts_at->toISOString(),
                'end' => $apt->ends_at->toISOString(),
                'backgroundColor' => $apt->staff->color,
                'borderColor' => $apt->staff->color,
                'extendedProps' => [
                    'reference' => $apt->reference,
                    'status' => $apt->status,
                    'staff_name' => $apt->staff->name,
                    'customer_name' => $apt->customer->full_name,
                    'service_name' => $apt->service->name,
                    'phone' => $apt->customer->phone,
                ],
            ])->toArray();
    }
}
