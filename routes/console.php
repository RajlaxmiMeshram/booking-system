<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Appointment;
use App\Jobs\SendWhatsAppMessage;
use App\Jobs\SendBirthdayMessages;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// 24-hour reminders
Schedule::call(function () {
    Appointment::with(['customer','service','staff','branch'])
        ->where('status', 'confirmed')
        ->where('reminder_24h_sent', false)
        ->whereBetween('starts_at', [now()->addHours(23), now()->addHours(25)])
        ->each(function ($apt) {
            SendWhatsAppMessage::dispatch($apt, 'reminder_24h');
            $apt->update(['reminder_24h_sent' => true]);
        });
})->hourly();

// 1-hour reminders
Schedule::call(function () {
    Appointment::with(['customer','service','staff','branch'])
        ->where('status', 'confirmed')
        ->where('reminder_1h_sent', false)
        ->whereBetween('starts_at', [now()->addMinutes(55), now()->addMinutes(65)])
        ->each(function ($apt) {
            SendWhatsAppMessage::dispatch($apt, 'reminder_1h');
            $apt->update(['reminder_1h_sent' => true]);
        });
})->everyFiveMinutes();

// Birthday messages
Schedule::job(new SendBirthdayMessages)->dailyAt('10:00');

// Promotional campaigns
Schedule::call(function () {
    \App\Models\Promotion::where('type', 'promotional')
        ->where('is_active', true)
        ->whereNotNull('send_at')
        ->where('send_at', '<=', now())
        ->whereNull('sent_at')
        ->each(function ($promo) {
            \App\Models\Customer::where('marketing_consent', true)
                ->when($promo->branch_id, fn($q) => $q->whereHas('appointments', fn($q2) => $q2->where('branch_id', $promo->branch_id)))
                ->each(fn($c) => app(\App\Services\WhatsAppService::class)->sendPromotion($c, $promo->message, ['name' => $c->first_name]));
            $promo->update(['sent_at' => now()]);
        });
})->everyFifteenMinutes();
