<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\WhatsAppWebhookController;
use App\Models\WhatsappMessage;

Route::redirect('/', '/booking');

Route::get('/booking', function () {
    return view('booking');
})->name('booking');

Route::get('/admin/login', \App\Livewire\AdminLogin::class)->name('admin.login');
Route::get('/therapist/register', \App\Livewire\TherapistRegister::class)->name('therapist.register');
Route::get('/therapist/dashboard', \App\Livewire\TherapistDashboard::class)->middleware('auth')->name('therapist.dashboard');

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('admin.appointments.index');
    Route::get('/appointments/events', [AppointmentController::class, 'calendarEvents'])->name('admin.appointments.events');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('admin.appointments.store');
    Route::patch('/appointments/{appointment}/reschedule', [AppointmentController::class, 'reschedule'])->name('admin.appointments.reschedule');
    Route::patch('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('admin.appointments.cancel');

    Route::get('/whatsapp/sandbox', function () {
        return view('admin.whatsapp.sandbox');
    })->name('admin.whatsapp.sandbox');

    Route::post('/whatsapp/simulate', [WhatsAppWebhookController::class, 'simulate'])->name('admin.whatsapp.simulate');
    
    Route::get('/whatsapp/messages', function () {
        return response()->json(
            WhatsappMessage::with('customer')
                ->orderBy('created_at', 'asc')
                ->take(100)
                ->get()
        );
    })->name('admin.whatsapp.messages');
});

Route::get('/webhook/whatsapp', [WhatsAppWebhookController::class, 'verify']);
Route::post('/webhook/whatsapp', [WhatsAppWebhookController::class, 'handle']);
