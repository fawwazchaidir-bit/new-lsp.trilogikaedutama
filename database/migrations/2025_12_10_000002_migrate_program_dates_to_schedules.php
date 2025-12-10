<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // add schedule reference to pesan_programs
        Schema::table('pesan_programs', function (Blueprint $table) {
            $table->foreignId('program_schedule_id')
                ->nullable()
                ->after('id_program')
                ->constrained('program_schedules')
                ->nullOnDelete();
        });

        // seed one schedule per existing program using existing date fields
        $now = now();
        $programs = DB::table('programs')->get();
        foreach ($programs as $program) {
            $scheduleId = DB::table('program_schedules')->insertGetId([
                'program_id' => $program->id,
                'registration_start' => $program->registration_start,
                'registration_end' => $program->registration_end,
                'event_start' => $program->event_start,
                'event_end' => $program->event_end,
                'quota' => $program->quota ?? 1,
                'status' => 'open',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('pesan_programs')
                ->where('id_program', $program->id)
                ->update(['program_schedule_id' => $scheduleId]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesan_programs', function (Blueprint $table) {
            if (Schema::hasColumn('pesan_programs', 'program_schedule_id')) {
                $table->dropForeign(['program_schedule_id']);
                $table->dropColumn('program_schedule_id');
            }
        });
    }
};
