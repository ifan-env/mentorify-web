<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'completion_reminder_sent_at')) {
                $table->timestamp('completion_reminder_sent_at')->nullable()->after('completed_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'completion_reminder_sent_at')) {
                $table->dropColumn('completion_reminder_sent_at');
            }
        });
    }
};
