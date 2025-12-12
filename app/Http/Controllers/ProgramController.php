<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\ProgramSchedule;
use App\Models\Category;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Log;
use Illuminate\Support\HtmlString;

class ProgramController extends Controller
{
	private $index = 0;

	/**
	 * Display a listing of the resource.
	 */
	public function index()
	{
		if (request()->ajax()) {
			$this->index = 0;
			$data = Program::with('schedules')->orderBy('created_at', 'desc')->get();

			return datatables()->of($data)
				->rawColumns(['status', 'jadwal_info'])
				->addColumn('DT_RowIndex', function ($row) {
					return ++$this->index;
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
					return $data->status === 'active'
						? '<span class="badge bg-success">Active</span>'
						: '<span class="badge bg-secondary">Inactive</span>';
				})
				->addColumn('action', function ($data) {
					$button = '
						<a class="btn btn-primary" href="' . route('admin.program.edit', $data->id) . '"><i class="bi bi-pencil"></i></a>
						<a class="btn btn-danger" href="#" onclick="deleteProgram(' . $data->id . ')"><i class="bi bi-trash"></i></a>
					';

					return new HtmlString($button);
				})
				->make(true);
		}

		return view('programs.index');
	}

	/**
	 * Show the form for creating a new resource.
	 */
	public function create()
	{
		$categories = Category::with('children')->whereNull('parent_id')->get();
		return view('programs.add_program', compact('categories'));
	}

	/**
	 * Store a newly created resource in storage.
	 */
	public function store(Request $request)
	{
		$date = str_replace([' ', '-', ':'], '', date('Y-m-d H:i:s', time()));

		$validatedData = $request->validate([
			'title' => 'required',
			'harga' => 'required',
			'content' => 'required',
			'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
			'rundown' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
			'link' => 'nullable|string|max:255',
			'status' => 'required',
			'harga_dp' => 'required',
			'category_id' => 'nullable|exists:categories,id',
			'curriculum' => 'nullable|json',
			'meta_title' => 'nullable|string|max:255',
			'meta_description' => 'nullable|string',
			'meta_keywords' => 'nullable|string',
			'schedule_registration_start.*' => 'date',
			'schedule_registration_end.*' => 'date',
			'schedule_event_start.*' => 'date',
			'schedule_event_end.*' => 'date',
			'schedule_quota.*' => 'integer|min:1',
			'schedule_status.*' => 'in:draft,open,closed,done',
		]);

		if ($request->hasFile('image')) {
			$image = $request->file('image');
			$newImage = $date . '_' . $image->getClientOriginalName();
			$image->move(public_path('image/program'), $newImage);
			$validatedData['image'] = $newImage;
		}

		if ($request->hasFile('rundown')) {
			$rundown = $request->file('rundown');
			$newRundown = $date . '_RD_' . $rundown->getClientOriginalName();
			$rundown->move(public_path('image/program'), $newRundown);
			$validatedData['rundown'] = $newRundown;
		}

		$program = Program::create([
			'title' => $validatedData['title'],
			'harga' => $validatedData['harga'],
			'content' => $validatedData['content'],
			'image' => $validatedData['image'] ?? null,
			'rundown' => $validatedData['rundown'] ?? null,
			'link' => $validatedData['link'] ?? null,
			'status' => $validatedData['status'],
			'harga_dp' => $validatedData['harga_dp'],
			'category_id' => $validatedData['category_id'] ?? null,
			'kurikulum' => $validatedData['curriculum'] ?? null,
			'meta_title' => $validatedData['meta_title'] ?? null,
			'meta_description' => $validatedData['meta_description'] ?? null,
			'meta_keywords' => $validatedData['meta_keywords'] ?? null,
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

		return redirect()->route('admin.program.index')->with('success', 'Program berhasil ditambahkan');
	}

	/**
	 * Display the specified resource.
	 */
	public function show(Program $program)
	{
		// Not used
	}

	/**
	 * Show the form for editing the specified resource.
	 */
	public function edit(Program $program)
	{
		$categories = Category::with('children')->whereNull('parent_id')->get();
		return view('programs.edit_program', compact('program', 'categories'));
	}

	/**
	 * Update the specified resource in storage.
	 */
	public function update(Request $request, Program $program)
	{
		$date = str_replace([' ', '-', ':'], '', date('Y-m-d H:i:s', time()));

		$validatedData = $request->validate([
			'title' => 'required',
			'harga' => 'required',
			'content' => 'required',
			'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
			'rundown' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
			'link' => 'nullable|string|max:255',
			'status' => 'required',
			'harga_dp' => 'required',
			'category_id' => 'nullable|exists:categories,id',
			'curriculum' => 'nullable|json',
			'meta_title' => 'nullable|string|max:255',
			'meta_description' => 'nullable|string',
			'meta_keywords' => 'nullable|string',
			'schedule_registration_start.*' => 'date|nullable',
			'schedule_registration_end.*' => 'date|nullable',
			'schedule_event_start.*' => 'date|nullable',
			'schedule_event_end.*' => 'date|nullable',
			'schedule_quota.*' => 'integer|min:1|nullable',
			'schedule_status.*' => 'in:draft,open,closed,done|nullable',
		]);

		if ($request->hasFile('image')) {
			$image = $request->file('image');
			if ($program->image && file_exists(public_path('image/program/' . $program->image))) {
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
			if ($program->rundown && file_exists(public_path('image/program/' . $program->rundown))) {
				unlink(public_path('image/program/' . $program->rundown));
			}
			$newRundown = $date . '_RD_' . $rundown->getClientOriginalName();
			$rundown->move(public_path('image/program'), $newRundown);
			$validatedData['rundown'] = $newRundown;
		} else {
			$validatedData['rundown'] = $program->rundown;
		}

		// Update program termasuk kurikulum
		// Debug logging removed
		$program->update([
			'title' => $validatedData['title'],
			'harga' => $validatedData['harga'],
			'content' => $validatedData['content'],
			'image' => $validatedData['image'],
			'rundown' => $validatedData['rundown'],
			'link' => $validatedData['link'] ?? null,
			'status' => $validatedData['status'],
			'harga_dp' => $validatedData['harga_dp'],
			'category_id' => $validatedData['category_id'] ?? null,
			'kurikulum' => $validatedData['curriculum'] ?? null,
			'meta_title' => $validatedData['meta_title'] ?? null,
			'meta_description' => $validatedData['meta_description'] ?? null,
			'meta_keywords' => $validatedData['meta_keywords'] ?? null,
		]);

		$eventStarts = $request->input('schedule_event_start', []);
		$scheduleIds = $request->input('schedule_id', []);
		$registrationStarts = $request->input('schedule_registration_start', []);
		$registrationEnds = $request->input('schedule_registration_end', []);
		$eventEnds = $request->input('schedule_event_end', []);
		$quotas = $request->input('schedule_quota', []);
		$statuses = $request->input('schedule_status', []);

		$keepIds = [];

		foreach ($eventStarts as $index => $eventStart) {
			if (!$eventStart) {
				continue;
			}

			$payload = [
				'registration_start' => $registrationStarts[$index] ?? null,
				'registration_end' => $registrationEnds[$index] ?? null,
				'event_start' => $eventStart,
				'event_end' => $eventEnds[$index] ?? null,
				'quota' => $quotas[$index] ?? 1,
				'status' => $statuses[$index] ?? 'draft',
			];

			$scheduleId = $scheduleIds[$index] ?? null;

			if ($scheduleId) {
				$program->schedules()->where('id', $scheduleId)->update($payload);
				$keepIds[] = $scheduleId;
			} else {
				$new = $program->schedules()->create($payload);
				$keepIds[] = $new->id;
			}
		}

		if (!empty($keepIds)) {
			$program->schedules()->whereNotIn('id', $keepIds)->delete();
		}

		return redirect()->route('admin.program.index')->with('success', 'Program berhasil diperbarui');
	}

	/**
	 * Remove the specified resource from storage.
	 */
	public function destroy(Program $program)
	{
		if ($program->image && file_exists(public_path('image/program/' . $program->image))) {
			unlink(public_path('image/program/' . $program->image));
		}
		if ($program->rundown && file_exists(public_path('image/program/' . $program->rundown))) {
			unlink(public_path('image/program/' . $program->rundown));
		}

		$program->delete();

		return redirect()->back()->with('success', 'Program berhasil dihapus');
	}
}

