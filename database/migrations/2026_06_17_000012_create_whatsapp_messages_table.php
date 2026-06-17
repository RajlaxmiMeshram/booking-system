<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('whatsapp_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete();
            $table->string('to_number');
            $table->enum('type', ['booking_confirm','reminder_24h','reminder_1h','cancellation','reschedule','birthday','promotional','bot_reply']);
            $table->text('message_body');
            $table->string('whatsapp_message_id')->nullable();
            $table->enum('status', ['queued','sent','delivered','read','failed'])->default('queued');
            $table->text('error')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_messages');
    }
};
