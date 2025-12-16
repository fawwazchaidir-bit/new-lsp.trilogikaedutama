<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\ProgramSchedule;
use Illuminate\Http\Request;

class ProgramScheduleController extends Controller
{
    /**
     * List schedules for a program.
     */
    public function index(Program $program)
    {
        $schedules = $program->schedules()->orderByDesc('event_start')->get();
        return view('program_schedules.index', compact('program', 'schedules'));
    }

    /**
     * Show create form for a program's schedule.
     */
    public function create(Program $program)
    {
        return view('program_schedules.create', compact('program'));
    }

    /**
     * Store a new schedule for a program.
     */
    public function store(Request $request, Program $program)
    {
        $validated = $request->validate([
            'event_start' => 'required|date',
            'event_end' => 'required|date|after_or_equal:event_start',
            'quota' => 'required|integer|min:1',
            'status' => 'required|in:draft,open,closed,done',
            'notes' => 'nullable|string',
        ]);

        $program->schedules()->create($validated);

        return redirect()->route('admin.program.schedules.index', $program->id)
            ->with('success', 'Jadwal berhasil ditambahkan');
    }

    /**
     * Show edit form for a schedule.
     */
    public function edit(ProgramSchedule $schedule)
    {
        $program = $schedule->program;
        return view('program_schedules.edit', compact('program', 'schedule'));
    }

    /**
     * Update a schedule.
     */
    public function update(Request $request, ProgramSchedule $schedule)
    {
        $validated = $request->validate([
            'event_start' => 'required|date',
            'event_end' => 'required|date|after_or_equal:event_start',
            'quota' => 'required|integer|min:1',
            'status' => 'required|in:draft,open,closed,done',
            'notes' => 'nullable|string',
        ]);

        $schedule->update($validated);

        return redirect()->route('admin.program.schedules.index', $schedule->program_id)
            ->with('success', 'Jadwal berhasil diperbarui');
    }

    /**
     * Remove a schedule.
     */
    public function destroy(ProgramSchedule $programSchedule)
    {
        $programId = $programSchedule->program_id;
        $programSchedule->delete();
        return redirect()->route('admin.program.schedules.index', $programId)
            ->with('success', 'Jadwal berhasil dihapus');
    }
}
