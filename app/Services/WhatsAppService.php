<?php
namespace App\Services;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\WhatsappMessage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    private string $token;
    private string $phoneId;

    public function __construct()
    {
        $dbToken = \App\Models\Setting::where('group', 'whatsapp_config')->where('name', 'token')->first();
        $dbPhoneId = \App\Models\Setting::where('group', 'whatsapp_config')->where('name', 'phone_id')->first();

        $this->token = $dbToken ? data_get($dbToken->payload, 'value') : (config('services.whatsapp.token') ?? 'dummy_token');
        $this->phoneId = $dbPhoneId ? data_get($dbPhoneId->payload, 'value') : (config('services.whatsapp.phone_id') ?? 'dummy_phone_id');
    }

    public function sendAppointmentConfirmation(Appointment $appointment): void
    {
        $customer = $appointment->customer;
        $number = $customer->whatsapp_number ?? $customer->phone;
        if (!$number) return;

        $message = $this->buildMessage('booking_confirm', [
            'name' => $customer->first_name,
            'reference' => $appointment->reference,
            'service' => $appointment->service->name,
            'staff' => $appointment->staff->name,
            'date' => $appointment->starts_at->format('D, d M Y'),
            'time' => $appointment->starts_at->format('g:i A'),
            'branch' => $appointment->branch->name,
            'branch_address' => $appointment->branch->address,
            'total' => number_format($appointment->total, 2),
        ]);

        $this->send($number, $message, $appointment->id, $customer->id, 'booking_confirm');
    }

    public function sendReminder(Appointment $appointment, string $type): void
    {
        $customer = $appointment->customer;
        $number = $customer->whatsapp_number ?? $customer->phone;
        if (!$number) return;

        $timeLeft = $type === 'reminder_24h' ? '24 hours' : '1 hour';
        $message = $this->buildMessage($type, [
            'name' => $customer->first_name,
            'reference' => $appointment->reference,
            'service' => $appointment->service->name,
            'date' => $appointment->starts_at->format('D, d M Y'),
            'time' => $appointment->starts_at->format('g:i A'),
            'time_left' => $timeLeft,
            'branch' => $appointment->branch->name,
        ]);

        $this->send($number, $message, $appointment->id, $customer->id, $type);
    }

    public function sendBirthdayOffer(Customer $customer, string $offerMessage): void
    {
        $number = $customer->whatsapp_number ?? $customer->phone;
        if (!$number || !$customer->whatsapp_opt_in) return;

        $message = str_replace(['{name}','{offer}'], [$customer->first_name, $offerMessage], $offerMessage);
        $this->send($number, $message, null, $customer->id, 'birthday');
    }

    public function sendPromotion(Customer $customer, string $messageTemplate, array $vars = []): void
    {
        $number = $customer->whatsapp_number ?? $customer->phone;
        if (!$number || !$customer->marketing_consent) return;

        $message = $messageTemplate;
        foreach ($vars as $k => $v) {
            $message = str_replace("{{$k}}", $v, $message);
        }
        $this->send($number, $message, null, $customer->id, 'promotional');
    }

    public function sendReschedule(Appointment $appointment): void
    {
        $customer = $appointment->customer;
        $number = $customer->whatsapp_number ?? $customer->phone;
        if (!$number) return;

        $message = $this->buildMessage('reschedule', [
            'name' => $customer->first_name,
            'reference' => $appointment->reference,
            'service' => $appointment->service->name,
            'date' => $appointment->starts_at->format('D, d M Y'),
            'time' => $appointment->starts_at->format('g:i A'),
        ]);

        $this->send($number, $message, $appointment->id, $customer->id, 'reschedule');
    }

    public function sendCancellation(Appointment $appointment): void
    {
        $customer = $appointment->customer;
        $number = $customer->whatsapp_number ?? $customer->phone;
        if (!$number) return;

        $message = $this->buildMessage('cancellation', [
            'name' => $customer->first_name,
            'reference' => $appointment->reference,
            'service' => $appointment->service->name,
        ]);

        $this->send($number, $message, $appointment->id, $customer->id, 'cancellation');
    }

    public function send(string $number, string $message, ?int $appointmentId, ?int $customerId, string $type): void
    {
        $number = preg_replace('/[^0-9]/', '', $number);
        if (strlen($number) === 10) $number = '91' . $number; // India default

        $log = WhatsappMessage::create([
            'customer_id' => $customerId,
            'appointment_id' => $appointmentId,
            'to_number' => $number,
            'type' => $type,
            'message_body' => $message,
            'status' => 'queued',
        ]);

        // If tokens are default/dummy, mark as sent directly for simulation purposes!
        if (empty($this->token) || $this->token === 'your_meta_whatsapp_token' || $this->token === 'dummy_token') {
            $log->update([
                'whatsapp_message_id' => 'SIM-' . uniqid(),
                'status' => 'sent',
            ]);
            return;
        }

        try {
            $response = Http::withToken($this->token)
                ->post("https://graph.facebook.com/v25.0/{$this->phoneId}/messages", [
                    'messaging_product' => 'whatsapp',
                    'to' => $number,
                    'type' => 'text',
                    'text' => ['body' => $message],
                ]);

            $data = $response->json();

            $log->update([
                'whatsapp_message_id' => $data['messages'][0]['id'] ?? null,
                'status' => $response->successful() ? 'sent' : 'failed',
                'error' => $response->failed() ? json_encode($data) : null,
            ]);
        } catch (\Exception $e) {
            $log->update(['status' => 'failed', 'error' => $e->getMessage()]);
            Log::error('WhatsApp send failed: ' . $e->getMessage());
        }
    }

    private function buildMessage(string $template, array $vars): string
    {
        $setting = \App\Models\Setting::where('group', 'whatsapp_templates')
            ->where('name', $template)->first();

        $tpl = $setting
            ? data_get($setting->payload, 'value')
            : $this->defaultTemplates()[$template] ?? '';

        foreach ($vars as $k => $v) {
            $tpl = str_replace("{{$k}}", $v, $tpl);
        }
        return $tpl;
    }

    private function defaultTemplates(): array
    {
        return [
            'booking_confirm' => "✅ *Booking Confirmed!*\n\nHi {name},\n\nYour appointment has been confirmed.\n\n📋 *Ref:* {reference}\n💆 *Service:* {service}\n👤 *Staff:* {staff}\n📅 *Date:* {date}\n🕐 *Time:* {time}\n📍 *Branch:* {branch}\n{branch_address}\n💰 *Total:* ₹{total}\n\nSee you soon! 🌸",
            'reminder_24h' => "⏰ *Reminder — Tomorrow!*\n\nHi {name}, just a reminder that your appointment is *tomorrow*.\n\n💆 {service}\n📅 {date} at {time}\n📍 {branch}\n\nRef: {reference}",
            'reminder_1h' => "🔔 *1 Hour Reminder*\n\nHi {name}, your appointment is in *1 hour*!\n\n💆 {service} at {time}\n📍 {branch}\n\nWe look forward to seeing you! 🌟",
            'reschedule' => "📅 *Appointment Rescheduled*\n\nHi {name},\n\nYour appointment has been rescheduled.\n\n💆 {service}\n📅 New Date: {date}\n🕐 New Time: {time}\n\nRef: {reference}",
            'cancellation' => "❌ *Appointment Cancelled*\n\nHi {name},\n\nYour appointment for *{service}* (Ref: {reference}) has been cancelled.\n\nFeel free to book again anytime! 🌸",
        ];
    }
}
