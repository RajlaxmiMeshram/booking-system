<?php
namespace App\Jobs;

use App\Models\Customer;
use App\Models\Promotion;
use App\Services\WhatsAppService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SendBirthdayMessages implements ShouldQueue
{
    use Dispatchable, Queueable, SerializesModels;

    public function handle(WhatsAppService $service): void
    {
        $promo = Promotion::where('type', 'birthday')
            ->where('is_active', true)->first();

        if (!$promo) return;

        $daysAhead = $promo->birthday_days_before ?? 3;

        Customer::where('whatsapp_opt_in', true)
            ->whereNotNull('date_of_birth')
            ->whereRaw("DATE_FORMAT(date_of_birth, '%m-%d') = ?", [now()->addDays($daysAhead)->format('m-d')])
            ->each(fn($customer) => $service->sendBirthdayOffer($customer, $promo->message));
    }
}
