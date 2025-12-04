<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
        $table->id();
        $table->foreignId('appointment_id')->constrained()->cascadeOnDelete();
        $table->decimal('total_amount', 10, 2);
        $table->decimal('paid_amount', 10, 2)->default(0);
        $table->string('status')->default('pending'); // pending, paid, cancelled
        $table->string('mpesa_checkout_id')->nullable();
        $table->string('mpesa_receipt')->nullable();
        $table->string('payment_phone')->nullable();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
