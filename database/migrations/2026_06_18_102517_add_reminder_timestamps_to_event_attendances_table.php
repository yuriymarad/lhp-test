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
        Schema::table('event_attendances', function (Blueprint $table) {
            $table->timestamp('reminded_3_days_at')->nullable()->after('email');
            $table->timestamp('reminded_24_hours_at')->nullable()->after('reminded_3_days_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event_attendances', function (Blueprint $table) {
            $table->dropColumn(['reminded_3_days_at', 'reminded_24_hours_at']);
        });
    }
};
