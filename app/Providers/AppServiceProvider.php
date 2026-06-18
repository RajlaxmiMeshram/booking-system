<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
     }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        try {
            if (Schema::hasTable('settings')) {
                // Load WhatsApp settings
                $whatsappSettings = \App\Models\Setting::where('group', 'whatsapp_config')->get();
                foreach ($whatsappSettings as $setting) {
                    $val = data_get($setting->payload, 'value');
                    if ($val !== null) {
                        config(["services.whatsapp.{$setting->name}" => $val]);
                    }
                }

                // Load General Settings
                $generalSettings = \App\Models\Setting::where('group', 'general_config')->get();
                foreach ($generalSettings as $setting) {
                    $val = data_get($setting->payload, 'value');
                    if ($val !== null) {
                        if ($setting->name === 'spa_name') {
                            config(['app.name' => $val]);
                        } elseif ($setting->name === 'timezone') {
                            config(['app.timezone' => $val]);
                            date_default_timezone_set($val);
                        } else {
                            config(["services.general.{$setting->name}" => $val]);
                        }
                    }
                }

                // Load Mail Settings
                $mailSettings = \App\Models\Setting::where('group', 'mail_config')->get();
                foreach ($mailSettings as $setting) {
                    $val = data_get($setting->payload, 'value');
                    if ($val !== null) {
                        if ($setting->name === 'host') config(['mail.mailers.smtp.host' => $val]);
                        if ($setting->name === 'port') config(['mail.mailers.smtp.port' => (int) $val]);
                        if ($setting->name === 'username') config(['mail.mailers.smtp.username' => $val]);
                        if ($setting->name === 'password') config(['mail.mailers.smtp.password' => $val]);
                        if ($setting->name === 'encryption') config(['mail.mailers.smtp.encryption' => $val]);
                        if ($setting->name === 'from_address') config(['mail.from.address' => $val]);
                        if ($setting->name === 'from_name') config(['mail.from.name' => $val]);
                    }
                }

                // Load Twilio settings
                $twilioSettings = \App\Models\Setting::where('group', 'twilio_config')->get();
                foreach ($twilioSettings as $setting) {
                    $val = data_get($setting->payload, 'value');
                    if ($val !== null) {
                        config(["services.twilio.{$setting->name}" => $val]);
                    }
                }

                // Load Google Maps settings
                $mapsSettings = \App\Models\Setting::where('group', 'third_party_config')->get();
                foreach ($mapsSettings as $setting) {
                    $val = data_get($setting->payload, 'value');
                    if ($val !== null) {
                        config(["services.thirdparty.{$setting->name}" => $val]);
                    }
                }

                // Load Payment Gateway settings
                $paymentSettings = \App\Models\Setting::where('group', 'payment_config')->get();
                foreach ($paymentSettings as $setting) {
                    $val = data_get($setting->payload, 'value');
                    if ($val !== null) {
                        if ($setting->name === 'stripe_key') config(['services.stripe.key' => $val]);
                        if ($setting->name === 'stripe_secret') config(['services.stripe.secret' => $val]);
                        if ($setting->name === 'razorpay_key') config(['services.razorpay.key' => $val]);
                        if ($setting->name === 'razorpay_secret') config(['services.razorpay.secret' => $val]);
                        if ($setting->name === 'gateway_mode') config(['services.payment.mode' => $val]);
                    }
                }
            }
        } catch (\Exception $e) {
            // Table doesn't exist yet during migrations, ignore
        }
    }
}
