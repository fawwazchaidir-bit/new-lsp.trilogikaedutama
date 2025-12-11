@extends('layouts.admin.main')
@section('style')
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <style>
                        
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
=======
                        <div class="col-12 mt-3">
                            <h5>Jadwal / Batch</h5>
                            <div class="mb-2">
                                <div class="row gx-2 align-items-center fw-bold small text-muted">
                                    <div class="col-md-2">Batch</div>
                                    <div class="col-md-2">Reg Start</div>
                                    <div class="col-md-2">Reg End</div>
                                    <div class="col-md-2">Start</div>
                                    <div class="col-md-2">End</div>
                                    <div class="col-md-1">Quota</div>
                                    <div class="col-md-1">Aksi</div>
                                </div>
                            </div>

                            <div id="schedulesContainer"></div>

                            <button type="button" class="btn btn-success my-3" onclick="addSchedule()">+ Tambah
                                Jadwal</button>

                            <small class="text-muted">Isi beberapa jadwal untuk batch yang berbeda.</small>
                            <hr>
                        </div>
                    </div>
                    <div class="row">
                        <div class="d-flex justify-content-end mt-3">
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

        // 2. Inisialisasi Quill kamu dengan handler upload gambar
        function quillImageHandler() {
            // allow user to paste/embed a URL first
            const urlInput = prompt('Masukkan URL gambar (atau kosongkan untuk memilih file dari komputer):');
            if (urlInput && urlInput.trim() !== '') {
                const range = quill.getSelection(true);
                quill.insertEmbed(range.index, 'image', urlInput.trim());
                quill.setSelection(range.index + 1);
                return;
            }

            // fallback to file upload
            const input = document.createElement('input');
            input.setAttribute('type', 'file');
            input.setAttribute('accept', 'image/*');
            input.click();
            input.onchange = async () => {
                const file = input.files[0];
                if (!file) return;
                const formData = new FormData();
                formData.append('image', file);
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                try {
                    const res = await fetch("{{ route('program.upload_content_image') }}", {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': token },
                        body: formData
                    });
                    const data = await res.json();
                    if (data && data.url) {
                        const range = quill.getSelection(true);
                        quill.insertEmbed(range.index, 'image', data.url);
                        quill.setSelection(range.index + 1);
                    } else {
                        alert('Gagal upload gambar.');
                    }
                } catch (err) {
                    console.error(err);
                    alert('Gagal upload gambar.');
                }
            };
        }

        var quill = new Quill('#editor', {
            theme: 'snow',
            modules: {
                toolbar: {
                    container: toolbarOptions,
                    handlers: { 'image': quillImageHandler }
                }
            }
        });

        // Helper to detect image URLs (more robust, allows query strings and encoded chars)
        function isImageUrl(url) {
            if (!url || typeof url !== 'string') return false;
            return /https?:\/\/[^\s]+\.(?:png|jpe?g|gif|svg|webp)(?:[\?&][^\s]*)?$/i.test(url.trim());
        }

        function replaceUrlWithImage(url, indexStart, urlLength) {
            try {
                quill.deleteText(indexStart, urlLength);
                quill.insertEmbed(indexStart, 'image', url.trim());
                quill.setSelection(indexStart + 1);
            } catch (err) {
                console.error('replaceUrlWithImage error', err);
            }
        }

        quill.root.addEventListener('paste', function(e) {
            const clipboard = (e.clipboardData || window.clipboardData);
            const text = clipboard.getData('text') || '';
            const html = clipboard.getData('text/html') || '';

            if (text && isImageUrl(text)) {
                e.preventDefault();
                const range = quill.getSelection(true) || { index: quill.getLength() };
                quill.insertEmbed(range.index, 'image', text.trim());
                quill.setSelection(range.index + 1);
                return;
            }

            if (html && /<img[^>]+src=["']([^"']+)["']/i.test(html)) {
                return;
            }
        });

        quill.on('text-change', function(delta, oldDelta, source) {
            try {
                const sel = quill.getSelection(true);
                if (!sel) return;
                const index = sel.index;
                if (index === 0) return;

                const windowSize = 400;
                const start = Math.max(0, index - windowSize);
                const textBefore = quill.getText(start, index - start);
                const urlMatch = textBefore.match(/(https?:\/\/[^\s\)\"']+\.(?:png|jpe?g|gif|svg|webp)(?:\?[^\s\)]*)?)(?:\s|$|\)|\"|')/i);
                if (urlMatch) {
                    const url = urlMatch[1];
                    const matchIndexInWindow = textBefore.lastIndexOf(url);
                    const absoluteIndex = start + matchIndexInWindow;
                    replaceUrlWithImage(url, absoluteIndex, url.length);
                }
            } catch (err) {
                console.error('text-change handler error', err);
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

        
        // Schedules dynamic helpers
        let scheduleCount = 0;
        function addSchedule(data = {}) {
            const container = document.getElementById('schedulesContainer');
            const idx = scheduleCount++;
            const row = document.createElement('div');
            row.classList.add('card', 'p-3', 'mb-2');
            row.innerHTML = `
                <div class="row gx-2 gy-2 align-items-center">
                    <div class="col-md-2">
                        <input type="text" name="schedules[${idx}][batch]" class="form-control form-control-sm" placeholder="Batch"
                            value="${data.batch ?? ''}">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="schedules[${idx}][registration_start]" class="form-control form-control-sm"
                            value="${data.registration_start ?? ''}">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="schedules[${idx}][registration_end]" class="form-control form-control-sm"
                            value="${data.registration_end ?? ''}">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="schedules[${idx}][start_date]" class="form-control form-control-sm"
                            value="${data.start_date ?? ''}">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="schedules[${idx}][end_date]" class="form-control form-control-sm"
                            value="${data.end_date ?? ''}">
                    </div>
                    <div class="col-md-1">
                        <input type="number" min="0" name="schedules[${idx}][quota]" class="form-control form-control-sm"
                            value="${data.quota ?? ''}" placeholder="Quota">
                    </div>
                    <div class="col-md-1 d-flex">
                        <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.card').remove()">Hapus</button>
                    </div>
                </div>
            `;
            container.appendChild(row);
        }

        // Prefill existing schedules from server
        const existingSchedules = {!! $program->schedules->map(function($s) { return [
            'batch' => $s->batch,
            'registration_start' => $s->registration_start,
            'registration_end' => $s->registration_end,
            'start_date' => $s->start_date,
            'end_date' => $s->end_date,
            'quota' => $s->quota,
        ]; })->toJson() !!};

        if (Array.isArray(existingSchedules) && existingSchedules.length > 0) {
            existingSchedules.forEach(s => addSchedule(s));
        }
>>>>>>> 9e3a6e0 (Implementasi multi jadwal pada program dan sekarang sudah bisa menambahkan gambar di quill)
    </script>
@endsection
