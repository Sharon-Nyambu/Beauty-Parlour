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
        // Check if table exists and add missing columns
        if (Schema::hasTable('mpesa_transactions')) {
            Schema::table('mpesa_transactions', function (Blueprint $table) {
                // Add missing columns if they don't exist
                if (!Schema::hasColumn('mpesa_transactions', 'response_code')) {
                    $table->string('response_code')->nullable();
                }
                if (!Schema::hasColumn('mpesa_transactions', 'response_description')) {
                    $table->string('response_description')->nullable();
                }
                if (!Schema::hasColumn('mpesa_transactions', 'customer_message')) {
                    $table->string('customer_message')->nullable();
                }
                if (!Schema::hasColumn('mpesa_transactions', 'result')) {
                    $table->json('result')->nullable();
                }
                if (!Schema::hasColumn('mpesa_transactions', 'status')) {
                    $table->string('status')->nullable()->default('pending');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Optional: remove columns if needed
    }
};
