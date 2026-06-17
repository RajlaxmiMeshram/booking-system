<?php
namespace App\Services;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Staff;
use App\Models\WhatsappBotSession;
use App\Services\AppointmentService;
use Carbon\Carbon;

class WhatsAppBotService
{
    public function __construct(
        private WhatsAppService $whatsapp,
        private AppointmentService $appointmentService
    ) {}

    public function handle(string $phone, string $message): void
    {
        $session = WhatsappBotSession::firstOrCreate(
            ['phone_number' => $phone],
            ['step' => 'idle', 'data' => []]
        );

        $msg = trim(strtolower($message));
        $reply = '';

        // Allow restart anytime
        if (in_array($msg, ['hi','hello','helo','hey','book','start','menu','0'])) {
            $session->update(['step' => 'select_branch', 'data' => []]);
            $reply = $this->greet($phone);
            $this->sendReply($phone, $reply);
            return;
        }

        if (in_array($msg, ['cancel','quit','stop','bye'])) {
            $session->update(['step' => 'idle', 'data' => []]);
            $this->sendReply($phone, "❌ Booking cancelled. Type *Hi* to start again anytime! 🌸");
            return;
        }

        switch ($session->step) {
            case 'select_branch':
                $reply = $this->handleBranchSelection($session, $message);
                break;
            case 'select_service':
                $reply = $this->handleServiceSelection($session, $message);
                break;
            case 'select_staff':
                $reply = $this->handleStaffSelection($session, $message);
                break;
            case 'select_date':
                $reply = $this->handleDateSelection($session, $message);
                break;
            case 'select_time':
                $reply = $this->handleTimeSelection($session, $message);
                break;
            case 'collect_name':
                $reply = $this->handleNameCollection($session, $message);
                break;
            case 'confirm':
                $reply = $this->handleConfirmation($session, $message, $phone);
                break;
            default:
                $reply = "👋 Type *Hi* to book an appointment!";
        }

        $this->sendReply($phone, $reply);
    }

    private function greet(string $phone): string
    {
        $branches = Branch::where('is_active', true)->get();
        $list = $branches->map(fn($b, $i) => ($i+1).". {$b->name}")->implode("\n");
        return "🌸 *Welcome to our Spa!*\n\nPlease select a branch:\n\n{$list}\n\nReply with the number (e.g. *1*)";
    }

    private function handleBranchSelection(WhatsappBotSession $session, string $msg): string
    {
        $branches = Branch::where('is_active', true)->get();
        $idx = (int)$msg - 1;
        $branch = $branches[$idx] ?? null;

        if (!$branch) return "❌ Invalid choice. Please reply with a number from the list.";

        $data = $session->data ?? [];
        $data['branch_id'] = $branch->id;
        $data['branch_name'] = $branch->name;
        $session->update(['step' => 'select_service', 'data' => $data]);

        $services = $branch->services()->with('category')->get();
        $list = $services->map(fn($s, $i) => ($i+1).". {$s->name} ({$s->duration}min) — ₹{$s->price}")->implode("\n");

        return "✅ *{$branch->name}* selected!\n\n💆 *Choose a service:*\n\n{$list}\n\nReply with the number.";
    }

    private function handleServiceSelection(WhatsappBotSession $session, string $msg): string
    {
        $data = $session->data ?? [];
        $branch = Branch::find($data['branch_id']);
        $services = $branch->services()->get();
        $idx = (int)$msg - 1;
        $service = $services[$idx] ?? null;

        if (!$service) return "❌ Invalid choice. Please reply with a number.";

        $data['service_id'] = $service->id;
        $data['service_name'] = $service->name;

        $staff = Staff::where('branch_id', $branch->id)
            ->where('is_active', true)
            ->where('accepts_online_booking', true)
            ->whereHas('services', fn($q) => $q->where('service_id', $service->id))
            ->with('user')
            ->get();

        $session->update(['step' => 'select_staff', 'data' => $data]);

        return "✅ *{$service->name}* selected!\n\n👤 *Choose a staff member:*\n\n0. 🎲 No preference\n".
            $staff->map(fn($s, $i) => ($i+1).". {$s->name}".($s->title ? " ({$s->title})" : ""))->implode("\n").
            "\n\nReply with the number.";
    }

    private function handleStaffSelection(WhatsappBotSession $session, string $msg): string
    {
        $data = $session->data ?? [];
        $branch = Branch::find($data['branch_id']);

        $staff = Staff::where('branch_id', $branch->id)
            ->where('is_active', true)
            ->where('accepts_online_booking', true)
            ->whereHas('services', fn($q) => $q->where('service_id', $data['service_id']))
            ->with('user')->get();

        if ($msg === '0') {
            $data['staff_id'] = null; // random assignment
            $data['staff_name'] = 'Any available';
        } else {
            $idx = (int)$msg - 1;
            $selected = $staff[$idx] ?? null;
            if (!$selected) return "❌ Invalid choice. Please reply with a number.";
            $data['staff_id'] = $selected->id;
            $data['staff_name'] = $selected->name;
        }

        $session->update(['step' => 'select_date', 'data' => $data]);

        $dates = collect(range(0, 6))->map(fn($d) => now()->addDays($d))
            ->map(fn($dt, $i) => ($i+1).". ".$dt->format('D, d M Y'))
            ->implode("\n");

        return "👤 *{$data['staff_name']}* selected!\n\n📅 *Choose a date:*\n\n{$dates}\n\nReply with the number.";
    }

    private function handleDateSelection(WhatsappBotSession $session, string $msg): string
    {
        $data = $session->data ?? [];
        $idx = (int)$msg - 1;
        if ($idx < 0 || $idx > 6) return "❌ Please choose a date from the list (1-7).";

        $date = now()->addDays($idx);
        $data['date'] = $date->toDateString();
        $data['date_display'] = $date->format('D, d M Y');

        // Get available slots
        $branch = Branch::find($data['branch_id']);
        $service = Service::find($data['service_id']);

        if ($data['staff_id']) {
            $staff = Staff::find($data['staff_id']);
        } else {
            // Pick first available staff
            $staff = Staff::where('branch_id', $branch->id)
                ->where('is_active', true)
                ->whereHas('services', fn($q) => $q->where('service_id', $service->id))
                ->first();
            if (!$staff) return "😔 No staff available for this service. Please choose a different date.";
            $data['staff_id'] = $staff->id;
            $data['staff_name'] = $staff->name;
        }

        $slots = $this->appointmentService->getAvailableSlots($branch, $service, $staff, $date);

        if ($slots->isEmpty()) return "😔 No available slots on {$data['date_display']}. Please choose another date.\n\nReply *back* to go back.";

        $data['slots'] = $slots->values()->toArray();
        $session->update(['step' => 'select_time', 'data' => $data]);

        $list = $slots->take(10)->map(fn($s, $i) => ($i+1).". {$s['display']}")->implode("\n");

        return "📅 *{$data['date_display']}*\n\n🕐 *Available times:*\n\n{$list}\n\nReply with the number.";
    }

    private function handleTimeSelection(WhatsappBotSession $session, string $msg): string
    {
        $data = $session->data ?? [];
        $slots = $data['slots'] ?? [];
        $idx = (int)$msg - 1;
        $slot = $slots[$idx] ?? null;

        if (!$slot) return "❌ Invalid choice. Please reply with a number.";

        $data['starts_at'] = $slot['datetime'];
        $data['time_display'] = $slot['display'];
        $session->update(['step' => 'collect_name', 'data' => $data]);

        return "🕐 *{$slot['display']}* selected!\n\n👤 Please enter your *full name* to complete booking:";
    }

    private function handleNameCollection(WhatsappBotSession $session, string $msg): string
    {
        $data = $session->data ?? [];
        $data['customer_name'] = $msg;
        $session->update(['step' => 'confirm', 'data' => $data]);

        $service = Service::find($data['service_id']);

        return "📋 *Please confirm your booking:*\n\n".
            "👤 Name: {$data['customer_name']}\n".
            "💆 Service: {$data['service_name']}\n".
            "👩💼 Staff: {$data['staff_name']}\n".
            "📅 Date: {$data['date_display']}\n".
            "🕐 Time: {$data['time_display']}\n".
            "💰 Price: ₹{$service->price}\n\n".
            "Reply *YES* to confirm or *NO* to cancel.";
    }

    private function handleConfirmation(WhatsappBotSession $session, string $msg, string $phone): string
    {
        if (strtolower($msg) !== 'yes') {
            $session->update(['step' => 'idle', 'data' => []]);
            return "❌ Booking cancelled. Type *Hi* to start again. 🌸";
        }

        $data = $session->data ?? [];

        // Find or create customer
        $customer = Customer::where('phone', $phone)
            ->orWhere('whatsapp_number', $phone)
            ->first();

        if (!$customer) {
            $nameParts = explode(' ', $data['customer_name'], 2);
            $customer = Customer::create([
                'first_name' => $nameParts[0],
                'last_name' => $nameParts[1] ?? '',
                'phone' => $phone,
                'whatsapp_number' => $phone,
                'whatsapp_opt_in' => true,
            ]);
        }

        // Assign staff if null (no preference)
        if (empty($data['staff_id'])) {
            $branch = Branch::find($data['branch_id']);
            $service = Service::find($data['service_id']);
            $date = Carbon::parse($data['starts_at']);
            
            $availableStaff = Staff::where('branch_id', $branch->id)
                ->where('is_active', true)
                ->whereHas('services', fn($q) => $q->where('service_id', $service->id))
                ->get()
                ->first(fn($s) => $s->isAvailableAt(Carbon::parse($data['starts_at']), Carbon::parse($data['starts_at'])->addMinutes($service->getTotalDuration())));
            
            if ($availableStaff) {
                $data['staff_id'] = $availableStaff->id;
            } else {
                return "❌ Sorry, the therapist is no longer available at this time. Type *Hi* to try another time.";
            }
        }

        $service = Service::find($data['service_id']);

        $appointment = $this->appointmentService->book([
            'branch_id' => $data['branch_id'],
            'customer_id' => $customer->id,
            'staff_id' => $data['staff_id'],
            'service_id' => $data['service_id'],
            'starts_at' => $data['starts_at'],
            'price' => $service->price,
        ]);

        $session->update(['step' => 'idle', 'data' => []]);

        return "🎉 *Booking Confirmed!*\n\nRef: *{$appointment->reference}*\n\nWe'll send you a reminder before your appointment. See you soon! 🌸";
    }

    private function sendReply(string $phone, string $message): void
    {
        // For bot reply logs:
        $customer = Customer::where('phone', $phone)->orWhere('whatsapp_number', $phone)->first();
        
        $this->whatsapp->send(
            $phone,
            $message,
            null,
            $customer?->id,
            'bot_reply'
        );
    }
}
