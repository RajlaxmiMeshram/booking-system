<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function run(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->string('payment_status')->default('pending')->after('total');
            $table->string('payment_gateway')->nullable()->after('payment_status');
            $table->string('payment_transaction_id')->nullable()->after('payment_gateway');
            $table->decimal('payment_amount', 10, 2)->nullable()->after('payment_transaction_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['payment_status', 'payment_gateway', 'payment_transaction_id', 'payment_amount']);
        });
    }
};
