<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     * Simplify program_schedules to use only start_time and end_time
     * start_time = registrasi buka + event mulai
     * end_time = registrasi tutup + event selesai
     */
    public function up(): void
    {
        Schema::table('program_schedules', function (Blueprint $table) {
            // Drop old columns
            $table->dropColumn(['registration_start', 'registration_end', 'event_start', 'event_end']);

            // Add new simplified columns
            $table->datetime('start_time')->nullable()->after('program_id');
            $table->datetime('end_time')->nullable()->after('start_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('program_schedules', function (Blueprint $table) {
            // Drop new columns
            $table->dropColumn(['start_time', 'end_time']);

            // Restore old columns
            $table->date('registration_start')->nullable()->after('program_id');
            $table->date('registration_end')->nullable()->after('registration_start');
            $table->date('event_start')->nullable()->after('registration_end');
            $table->date('event_end')->nullable()->after('event_start');
        });
    }
};
