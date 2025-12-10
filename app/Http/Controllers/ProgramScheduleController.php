<?php

namespace App\Http\Controllers;

use App\Models\ProgramSchedule;
use Illuminate\Http\Request;

class ProgramScheduleController extends Controller
{
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProgramSchedule $programSchedule)
    {
        // Get the program ID before deleting the schedule
        $programId = $programSchedule->program_id;

        // Delete the schedule
        $programSchedule->delete();

        // Redirect back to edit form with success message
        return redirect()->route('program.edit', $programId)
            ->with('success', 'Jadwal berhasil dihapus');
    }
}
