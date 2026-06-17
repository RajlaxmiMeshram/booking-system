<?php
namespace App\Jobs;

use App\Models\Appointment;
use App\Services\WhatsAppService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendWhatsAppMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 30;

    public function __construct(
        public Appointment $appointment,
        public string $type
    ) {}

    public function handle(WhatsAppService $service): void
    {
        match ($this->type) {
            'booking_confirm' => $service->sendAppointmentConfirmation($this->appointment),
            'reminder_24h'    => $service->sendReminder($this->appointment, 'reminder_24h'),
            'reminder_1h'     => $service->sendReminder($this->appointment, 'reminder_1h'),
            'reschedule'      => $service->sendReschedule($this->appointment),
            'cancellation'    => $service->sendCancellation($this->appointment),
            default           => null,
        };
    }
}
