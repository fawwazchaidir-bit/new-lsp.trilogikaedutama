@extends('layouts.admin.main')
@section('style')
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <style>
        body.theme-dark p {
            margin-bottom: 0rem;
            margin-top: 0;
        }
    </style>
@endsection
@section('content')
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">New Program</h4>
            </div>
            <div class="card-body">
                <form id="form" action="{{ route('program.update', $program->id) }}" method="post"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="basicInput">Title</label>
                                <input type="text" value="{{ $program->title }}" name="title" class="form-control">
                            </div>
                        </div>

                        <div class="col-4">
                            <div class="form-group">
                                <label for="basicInput">Mulai</label>
                                <input type="date" value="{{ $program->start_date }}" name="start_date"
                                    class="form-control">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label for="basicInput">Selesai</label>
                                <input type="date" value="{{ $program->end_date }}" name="end_date" class="form-control">
                            </div>
                        </div>

                        <div class="col-4">
                            <label for="basicInput">Status</label>
                            <div class="d-flex">
                                <input type="radio" class="btn-check" name="status" id="success-outlined"
                                    autocomplete="off" value="active" {{ $program->status == 'active' ? 'checked' : '' }}>
                                <label class="btn btn-outline-success me-2" for="success-outlined">Active</label>

                                <input type="radio" class="btn-check" name="status" id="secondary-outlined"
                                    autocomplete="off" value="inactive"
                                    {{ $program->status == 'inactive' ? 'checked' : '' }}>
                                <label class="btn btn-outline-secondary" for="secondary-outlined">Inactive</label>
                            </div>
                        </div>


                        <div class="col-12">
                            <div class="form-group">
                                <label for="basicInput">Content</label>
                                <div id="editor" style="height: 240px;">{!! $program->content !!}
                                </div>
                                <textarea name="content" id="quill-content" hidden></textarea>
                            </div>
                        </div>
                        <div class="col-12">
                            <table class="table">
                                <tr>
                                    <td><img src="{{ asset('/image/program/' . $program->image) }}" class="img-fluid"
                                            style="width: 50%;" alt="">
                                    </td>
                                    <td><img src="{{ asset('/image/program/' . $program->rundown) }}" class="img-fluid"
                                            style="width: 50%;" alt=""></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-6">
                            <label for="basicInput">Image Program</label>
                            <input type="file" class="form-control" name="image">
                        </div>
                        <div class="col-6">
                            <label for="basicInput">Image Rundown</label>
                            <input type="file" class="form-control" name="rundown"></td>
                        </div>
                        <div class="col-6">
                            <label for="basicInput">Harga</label>
                            <input type="text" value="{{ $program->harga }}" name="harga" class="form-control">
                        </div>
                        <div class="col-6">
                            <label for="basicInput">Link</label>
                            <input type="text" value="{{ $program->link }}" name="link" class="form-control">
                        </div>
                        <div class="col-6">
                            <label for="basicInput">Harga DP</label>
                            <input type="text" value="{{ $program->harga_dp }}" name="harga_dp" class="form-control">
                        </div>

                        <div class="col-12">
                            <div class="d-flex align-items-center justify-content-between mt-4 mb-2">
                                <h5>Jadwal</h5>
                                <button type="button" class="btn btn-success btn-sm" onclick="addScheduleBlock()">+ Tambah Jadwal</button>
                            </div>
                        </div>

                        <!-- Existing Schedules -->
                        <div class="col-12">
                            <div id="existingSchedules">
                                @foreach($program->schedules as $schedule)
                                    <div class="card mb-3 border border-1 schedule-item">
                                        <div class="card-header d-flex justify-content-between align-items-center">
                                            <span>Jadwal Existing - {{ optional($schedule->event_start)->format('d M Y') }}</span>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteExistingSchedule({{ $schedule->id }})" form="deleteScheduleForm{{ $schedule->id }}">Hapus</button>
                                            <form id="deleteScheduleForm{{ $schedule->id }}" action="{{ route('program-schedule.destroy', $schedule->id) }}" method="POST" style="display:none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                        <div class="card-body row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Registrasi Dibuka</label>
                                                <input type="date" value="{{ $schedule->registration_start }}" class="form-control" disabled>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Registrasi Ditutup</label>
                                                <input type="date" value="{{ $schedule->registration_end }}" class="form-control" disabled>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Event Mulai</label>
                                                <input type="date" value="{{ $schedule->event_start }}" class="form-control" disabled>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Event Selesai</label>
                                                <input type="date" value="{{ $schedule->event_end }}" class="form-control" disabled>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Quota</label>
                                                <input type="number" value="{{ $schedule->quota }}" class="form-control" disabled>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Status</label>
                                                <input type="text" value="{{ $schedule->status }}" class="form-control" disabled>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- New Schedules Container -->
                        <div class="col-12">
                            <div id="scheduleContainer"></div>
                        </div>
                            <button class="btn btn-primary me-2" id="submit-button" type="submit">Simpan</button>
                            <a class="btn btn-primary" href="{{ route('program.index') }}" type="submit">Kembali</a>
                        </div>
                    </div>
            </div>
            </form>
        </div>
        </div>
    </section>
@endsection
@section('script')
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <script>
        // 1. Toolbar kamu
        let toolbarOptions = [
            ['bold', 'italic', 'underline', 'strike'], // toggled buttons
            ['blockquote', 'link'],
            [{
                'list': 'ordered'
            }, {
                'list': 'bullet'
            }],
            [{
                'header': [1, 2, 3, 4, 5, 6, false]
            }],
            [{
                'align': []
            }],
        ];

        // 2. Inisialisasi Quill kamu
        var quill = new Quill('#editor', {
            theme: 'snow',
            modules: {
                toolbar: toolbarOptions
            }
        });

        // 3. MutationObserver untuk awasi perubahan DOM
        // const editor = document.querySelector('#editor .ql-editor');

        // const observer = new MutationObserver(function(mutationsList, observer) {
        //     mutationsList.forEach(function(mutation) {
        //         if (mutation.type === 'childList') {
        //             mutation.addedNodes.forEach(function(node) {
        //                 if (node.nodeName === 'UL') {
        //                     node.classList.add('custom-list'); // Tambahkan class
        //                 }
        //                 // Tambah ke OL juga kalau mau custom ordered list
        //                 if (node.nodeName === 'OL') {
        //                     node.classList.add('custom-list');
        //                 }
        //             });
        //         }
        //     });
        // });

        // observer.observe(editor, {
        //     childList: true,
        //     subtree: true
        // });

        // 4. Listener form submit (punyamu)
        document.querySelector('#form').addEventListener('submit', function() {
            var quillContent = document.querySelector('#editor .ql-editor').innerHTML;
            document.querySelector('#quill-content').value = quillContent;
        });

        let scheduleCount = 0;

        function addScheduleBlock() {
            scheduleCount++;
            const container = document.getElementById('scheduleContainer');

            const block = document.createElement('div');
            block.classList.add('card', 'mb-3', 'border', 'border-1');
            block.innerHTML = `
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Jadwal Baru ${scheduleCount}</span>
                    <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.card').remove()">Hapus</button>
                </div>
                <div class="card-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Registrasi Dibuka</label>
                        <input type="date" name="schedule_registration_start[]" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Registrasi Ditutup</label>
                        <input type="date" name="schedule_registration_end[]" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Event Mulai *</label>
                        <input type="date" name="schedule_event_start[]" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Event Selesai *</label>
                        <input type="date" name="schedule_event_end[]" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Quota *</label>
                        <input type="number" min="1" name="schedule_quota[]" class="form-control" value="1" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status Jadwal</label>
                        <select name="schedule_status[]" class="form-select">
                            <option value="open" selected>Open</option>
                            <option value="draft">Draft</option>
                            <option value="closed">Closed</option>
                            <option value="done">Done</option>
                        </select>
                    </div>
                </div>
            `;
            container.appendChild(block);
        }

        function deleteExistingSchedule(scheduleId) {
            if (confirm('Yakin hapus jadwal ini?')) {
                document.getElementById('deleteScheduleForm' + scheduleId).submit();
            }
        }

        // init schedules if editing
        document.addEventListener('DOMContentLoaded', () => {
            // optional: pre-fill if needed
        });
    </script>
@endsection
