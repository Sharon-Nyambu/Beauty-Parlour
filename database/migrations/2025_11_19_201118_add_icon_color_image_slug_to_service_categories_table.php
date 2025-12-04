<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services_categories', function (Blueprint $table) {
            $table->string('icon')->nullable()->after('active');
            $table->string('color')->nullable()->after('icon');
            $table->string('image')->nullable()->after('color');
            $table->string('slug')->nullable()->unique()->after('image');
        });
    }

    public function down(): void
    {
        Schema::table('services_categories', function (Blueprint $table) {
            $table->dropColumn(['icon', 'color', 'image', 'slug']);
        });
    }
};
