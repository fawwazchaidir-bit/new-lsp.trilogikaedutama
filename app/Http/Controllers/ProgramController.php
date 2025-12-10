<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\ProgramSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class ProgramController extends Controller
{
    private $index = 0;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //datatable
        if (request()->ajax()) {
            $this->index = 0; // Initialize the index counter
            $data = Program::with('schedules')->orderBy('created_at', 'desc')->get();
            return datatables()->of($data)
                ->rawColumns(['status', 'jadwal_info'])
                ->addColumn('DT_RowIndex', function ($row) {
                    return ++$this->index; // Increment the index
                })
                ->addColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->addColumn('jadwal_info', function ($data) {
                    $count = $data->schedules->count();
                    $nextSchedule = $data->schedules->where('status', 'open')->sortBy('event_start')->first();
                    $nextDate = $nextSchedule ? optional($nextSchedule->event_start)->format('d M Y') : 'Belum ada';
                    return '<span class="badge bg-info">' . $count . ' Jadwal</span><br><small>' . $nextDate . '</small>';
                })
                ->addColumn('status', function ($data) {
                    if ($data->status == 'active') {
                        return '<span class="badge bg-success">Active</span>';
                    } else {
                        return '<span class="badge bg-secondary">Inactive</span>';
                    }
                })
                ->addColumn('action', function ($data) {
                    $button = '
                <a class="btn btn-primary" href="' . route('program.edit', $data->id) . '"><i class="bi bi-pencil"></i></a>
                <a class="btn btn-danger " href="#" onclick="deleteProgram(' . $data->id . ')"><i class="bi bi-trash"></i></a>

                ';

                    return new HtmlString($button);
                })->make(true);
        }

        return view('programs.index');
        // return view('programs.index', compact('programs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('programs.add_program');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $date = str_replace([' ', '-', ':'], '', date('Y-m-d H:i:s', time()));
        // dd($date);
        $validatedData = $request->validate([
            'title' => 'required',
            'harga' => 'required',
            'harga_dp' => 'required',
            'content' => 'required',
            'start_date' => 'nullable',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'rundown' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'link' => 'string|max:255',
            'schedule_registration_start.*' => 'nullable|date',
            'schedule_registration_end.*' => 'nullable|date|after_or_equal:schedule_registration_start.*',
            'schedule_event_start.*' => 'required|date',
            'schedule_event_end.*' => 'required|date|after_or_equal:schedule_event_start.*',
            'schedule_quota.*' => 'required|integer|min:1',
            'schedule_status.*' => 'required|in:draft,open,closed,done',
        ]);

        // $newFileName = $date . '_' . $request->file('image')->getClientOriginalName();
        // $request->file('image')->storeAs('public/images', $newFileName);
        // dd($request->all());

        $fileName = null;
        $fileNameRundown = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = $date . '_' . $file->getClientOriginalName();
            $filePath = public_path() . '/image/program/';
            $file->move($filePath, $fileName);
        }
        if ($request->hasFile('rundown')) {
            $fileRundown = $request->file('rundown');
            $fileNameRundown = $date . '_' . 'RD' . '_' . $fileRundown->getClientOriginalName();
            $filePathRundown = public_path() . '/image/program/';
            $fileRundown->move($filePathRundown, $fileNameRundown);
        }

        $program = Program::create([
            'title' => $validatedData['title'],
            'harga' => $validatedData['harga'],
            'content' => $validatedData['content'],
            'start_date' => $validatedData['start_date'] ?? null,
            'end_date' => $request['end_date'],
            'link' => $validatedData['link'],
            'image' => $fileName,
            'rundown' => $fileNameRundown,
            'harga_dp' => $validatedData['harga_dp'],
        ]);

        $scheduleStarts = $request->input('schedule_event_start', []);
        foreach ($scheduleStarts as $idx => $eventStart) {
            if (!$eventStart) {
                continue;
            }
            ProgramSchedule::create([
                'program_id' => $program->id,
                'registration_start' => $request->input('schedule_registration_start.' . $idx),
                'registration_end' => $request->input('schedule_registration_end.' . $idx),
                'event_start' => $eventStart,
                'event_end' => $request->input('schedule_event_end.' . $idx),
                'quota' => $request->input('schedule_quota.' . $idx, 1),
                'status' => $request->input('schedule_status.' . $idx, 'open'),
            ]);
        }

        return redirect()->route('program.index')->with('success', 'Program berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(program $program)
    {
        //
        // $image = Storage::disk('public')->exists('images/' . $program->image);
        // dd($image);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(program $program)
    {
        //
        return view('programs.edit_program', compact('program'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, program $program)
    {
        //
        $date = str_replace([' ', '-', ':'], '', date('Y-m-d H:i:s', time()));
        $validatedData = $request->validate([
            'title' => 'required',
            'harga' => 'required',
            'content' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'rundown' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'link' => 'string|max:255',
            'status' => 'required',
            'harga_dp' => 'required',
            'schedule_registration_start.*' => 'date',
            'schedule_registration_end.*' => 'date',
            'schedule_event_start.*' => 'date',
            'schedule_event_end.*' => 'date',
            'schedule_quota.*' => 'integer|min:1',
            'schedule_status.*' => 'in:draft,open,closed,done',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            if (file_exists(public_path('image/program/' . $program->image))) {
                unlink(public_path('image/program/' . $program->image));
            }
            $newImage = $date . '_' . $image->getClientOriginalName();
            $image->move(public_path('image/program'), $newImage);
            $validatedData['image'] = $newImage;
        } else {
            $validatedData['image'] = $program->image;
        }

        if ($request->hasFile('rundown')) {
            $rundown = $request->file('rundown');
            if (file_exists(public_path('image/program/' . $program->rundown))) {
                if ($program->rundown != null) {
                    unlink(public_path('image/program/' . $program->rundown));
                }
            }
            $newRundown = $date . '_' . 'RD' . '_' . $rundown->getClientOriginalName();
            $rundown->move(public_path('image/program'), $newRundown);
            $validatedData['rundown'] = $newRundown;
        } else {
            $validatedData['rundown'] = $program->rundown;
        }

        // Update program basic info
        $program->update($validatedData);
        $program->update(['end_date' => $request['end_date']]);

        // Handle new schedules if provided
        if ($request->has('schedule_registration_start')) {
            $registrationStarts = $request->input('schedule_registration_start', []);
            $registrationEnds = $request->input('schedule_registration_end', []);
            $eventStarts = $request->input('schedule_event_start', []);
            $eventEnds = $request->input('schedule_event_end', []);
            $quotas = $request->input('schedule_quota', []);
            $statuses = $request->input('schedule_status', []);

            // Filter out empty rows
            $schedules = [];
            foreach ($registrationStarts as $index => $regStart) {
                if ($regStart && isset($registrationEnds[$index]) && isset($eventStarts[$index]) &&
                    isset($eventEnds[$index]) && isset($quotas[$index])) {
                    $schedules[] = [
                        'registration_start' => $regStart,
                        'registration_end' => $registrationEnds[$index],
                        'event_start' => $eventStarts[$index],
                        'event_end' => $eventEnds[$index],
                        'quota' => $quotas[$index],
                        'status' => $statuses[$index] ?? 'draft',
                    ];
                }
            }

            // Create new schedules
            foreach ($schedules as $schedule) {
                $program->schedules()->create($schedule);
            }
        }        return redirect()->route('program.index')->with('success', 'Program berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(program $program)
    {
        //
        // if (Storage::disk('public')->exists('images/' . $program->image)) {
        //     Storage::disk('public')->delete('images/' . $program->image);
        // }

        if (file_exists(public_path('image/program/' . $program->image))) {
            unlink(public_path('image/program/' . $program->image));
        }
        if (file_exists(public_path('image/program/' . $program->rundown))) {
            unlink(public_path('image/program/' . $program->rundown));
        }

        $program->delete();

        return redirect()->back()->with('success', 'Program berhasil dihapus');
    }
}
