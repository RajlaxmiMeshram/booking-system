<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->nullable();
            $table->string('phone');
            $table->string('whatsapp_number')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male','female','other','prefer_not_to_say'])->nullable();
            $table->text('notes')->nullable();
            $table->text('allergies')->nullable();
            $table->string('preferred_language')->default('en');
            $table->boolean('marketing_consent')->default(false);
            $table->boolean('whatsapp_opt_in')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
