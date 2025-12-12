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
                <form id="form" action="{{ route('admin.program.update', $program->id) }}" method="post"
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
                                <div id="editor" style="height: 240px;"></div>
                                <textarea name="content" id="quill-content" hidden></textarea>
                                <input type="hidden" id="content-old" value="{!! $program->content !!}">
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
                            <label for="category_id">Kategori & Subkategori</label>
                            <select name="category_id" id="category_id" class="form-select">
                                <option value="">Pilih subkategori (opsional)</option>
                                @foreach(($categories ?? []) as $parent)
                                    <optgroup label="{{ $parent->name }}">
                                        @foreach($parent->children as $child)
                                            <option value="{{ $child->id }}" {{ $program->category_id == $child->id ? 'selected' : '' }}>{{ $child->name }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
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
                                            <input type="hidden" name="schedule_id[]" value="{{ $schedule->id }}">
                                            <div class="col-md-6">
                                                <label class="form-label">Registrasi Dibuka</label>
                                                <input type="date" name="schedule_registration_start[]" value="{{ optional($schedule->registration_start)->format('Y-m-d') }}" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Registrasi Ditutup</label>
                                                <input type="date" name="schedule_registration_end[]" value="{{ optional($schedule->registration_end)->format('Y-m-d') }}" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Event Mulai</label>
                                                <input type="date" name="schedule_event_start[]" value="{{ optional($schedule->event_start)->format('Y-m-d') }}" class="form-control" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Event Selesai</label>
                                                <input type="date" name="schedule_event_end[]" value="{{ optional($schedule->event_end)->format('Y-m-d') }}" class="form-control" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Quota</label>
                                                <input type="number" name="schedule_quota[]" value="{{ $schedule->quota }}" class="form-control" min="1" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Status</label>
                                                <select name="schedule_status[]" class="form-select">
                                                    <option value="draft" {{ $schedule->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                                    <option value="open" {{ $schedule->status === 'open' ? 'selected' : '' }}>Open</option>
                                                    <option value="closed" {{ $schedule->status === 'closed' ? 'selected' : '' }}>Closed</option>
                                                    <option value="done" {{ $schedule->status === 'done' ? 'selected' : '' }}>Done</option>
                                                </select>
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

                        <!-- Kurikulum Section -->
                        <div class="col-12 mt-4">
                            <h5>Kurikulum</h5>
                            <div id="accordionContainer"></div>

                            <button type="button" class="btn btn-success my-3" onclick="addAccordion()">+ Tambah Section
                                (Accordion)</button>

                            <!-- Hidden Input untuk JSON -->
                            <input type="hidden" name="curriculum" id="curriculumJson" value="{{ $program->kurikulum }}">
                        </div>

                        <div class="col-12">
                            <button class="btn btn-primary me-2" id="submit-button" type="submit">Simpan</button>
                            <a class="btn btn-primary" href="{{ route('admin.program.index') }}" type="submit">Kembali</a>
                        </div>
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
            ['blockquote', 'link', 'image', 'video'],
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

        // Fungsi untuk resize gambar otomatis (max 1080px seperti Instagram)
        function resizeImage(file, maxWidth = 1080, maxHeight = 1080, quality = 0.9) {
            return new Promise((resolve, reject) => {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var img = new Image();
                    img.onload = function() {
                        var canvas = document.createElement('canvas');
                        var ctx = canvas.getContext('2d');

                        var width = img.width;
                        var height = img.height;

                        // Hitung dimensi baru dengan mempertahankan aspect ratio
                        if (width > height) {
                            if (width > maxWidth) {
                                height = Math.round((height * maxWidth) / width);
                                width = maxWidth;
                            }
                        } else {
                            if (height > maxHeight) {
                                width = Math.round((width * maxHeight) / height);
                                height = maxHeight;
                            }
                        }

                        canvas.width = width;
                        canvas.height = height;

                        // Draw image ke canvas dengan ukuran baru
                        ctx.drawImage(img, 0, 0, width, height);

                        // Convert canvas ke base64 dengan kompresi
                        var resizedBase64 = canvas.toDataURL('image/jpeg', quality);
                        resolve(resizedBase64);
                    };
                    img.onerror = reject;
                    img.src = e.target.result;
                };
                reader.onerror = reject;
                reader.readAsDataURL(file);
            });
        }

        // 2. Inisialisasi Quill kamu dengan konten existing
        var quill = new Quill('#editor', {
            theme: 'snow',
            modules: {
                toolbar: {
                    container: toolbarOptions,
                    handlers: {
                        image: function() {
                            var choice = prompt('Pilih:\n1 = Upload gambar dari komputer\n2 = Embed dari URL/link gambar\n\nMasukkan 1 atau 2:');

                            if (choice === '1') {
                                var input = document.createElement('input');
                                input.setAttribute('type', 'file');
                                input.setAttribute('accept', 'image/*');
                                input.click();

                                input.onchange = async function() {
                                    var file = input.files[0];
                                    if (file) {
                                        try {
                                            // Resize gambar sebelum insert
                                            var resizedBase64 = await resizeImage(file);
                                            var range = quill.getSelection();
                                            quill.insertEmbed(range.index, 'image', resizedBase64);
                                        } catch (error) {
                                            console.error('Error resizing image:', error);
                                            alert('Gagal memproses gambar');
                                        }
                                    }
                                };
                            } else if (choice === '2') {
                                var imageUrl = prompt('Masukkan URL gambar:');
                                if (imageUrl) {
                                    var range = quill.getSelection();
                                    quill.insertEmbed(range.index, 'image', imageUrl);
                                }
                            }
                        },
                        video: function() {
                            var url = prompt('Masukkan URL embed (YouTube, Vimeo, atau iframe html):');
                            if (url) {
                                // Jika input adalah URL YouTube atau Vimeo, konversi ke embed format
                                if (url.includes('youtube.com') || url.includes('youtu.be')) {
                                    var videoId = url.split('v=')[1] || url.split('youtu.be/')[1];
                                    if (videoId) {
                                        videoId = videoId.split('&')[0];
                                        var range = quill.getSelection();
                                        quill.insertEmbed(range.index, 'video', 'https://www.youtube.com/embed/' + videoId);
                                    }
                                } else if (url.includes('vimeo.com')) {
                                    var videoId = url.split('vimeo.com/')[1];
                                    if (videoId) {
                                        var range = quill.getSelection();
                                        quill.insertEmbed(range.index, 'video', 'https://player.vimeo.com/video/' + videoId);
                                    }
                                } else {
                                    // Jika URL custom, anggap sudah dalam format embed
                                    var range = quill.getSelection();
                                    quill.insertEmbed(range.index, 'video', url);
                                }
                            }
                        }
                    }
                }
            }
        });

        // Set konten editor dari value yang sudah disimpan
        var oldContent = document.getElementById('content-old').value;
        if (oldContent) {
            quill.root.innerHTML = oldContent;
        }

        // Sebelum submit, pastikan content terisi di textarea
        document.querySelector('#form').addEventListener('submit', function(e) {
            var quillContent = quill.root.innerHTML;
            if (!quillContent || quillContent.trim() === '<p><br></p>') {
                // Jika kosong, gunakan konten lama
                quillContent = oldContent;
            }
            document.querySelector('#quill-content').value = quillContent;
        });

        // Handle paste image dari clipboard
        document.querySelector('#editor').addEventListener('paste', async function(e) {
            var items = (e.clipboardData || e.originalEvent.clipboardData).items;
            for (var i = 0; i < items.length; i++) {
                if (items[i].kind === 'file' && items[i].type.indexOf('image') !== -1) {
                    e.preventDefault();
                    var file = items[i].getAsFile();
                    try {
                        // Resize gambar sebelum insert
                        var resizedBase64 = await resizeImage(file);
                        var range = quill.getSelection();
                        quill.insertEmbed(range.index, 'image', resizedBase64);
                    } catch (error) {
                        console.error('Error resizing pasted image:', error);
                        alert('Gagal memproses gambar yang dipaste');
                    }
                }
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

        // 4. Listener form submit
        // (Sudah dihandle di Quill initialization di atas)

        let accordionCount = 0;
        let scheduleCount = 0;

        // Fungsi untuk menambah accordion/section
        function addAccordion() {
            accordionCount++;
            let accordionContainer = document.getElementById('accordionContainer');

            let accordionItem = document.createElement('div');
            accordionItem.classList.add('card', 'mb-3');
            accordionItem.innerHTML = `
            <div class="card-header">
                <input type="text" class="form-control mb-2" placeholder="Judul Section" name="section_title" data-section-title>
                <button type="button" class="btn btn-sm btn-primary" onclick="addMateri(this)">+ Tambah Materi</button>
                <button type="button" class="btn btn-sm btn-danger" onclick="removeAccordion(this)">Hapus Section</button>
            </div>
            <div class="card-body materi-container"></div>
        `;
            accordionContainer.appendChild(accordionItem);
        }

        function addMateri(button) {
            let materiContainer = button.closest('.card').querySelector('.materi-container');
            let materiItem = document.createElement('div');
            materiItem.classList.add('row', 'mb-2');
            materiItem.innerHTML = `
            <div class="col-md-6">
                <input type="text" class="form-control" placeholder="Nama Materi" name="materi_name" data-materi-name>
            </div>
            <div class="col-md-4">
                <input type="number" class="form-control" placeholder="JP" name="materi_jp" data-materi-jp>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger btn-sm" onclick="removeMateri(this)">Hapus</button>
            </div>
        `;
            materiContainer.appendChild(materiItem);
        }

        function removeAccordion(button) {
            button.closest('.card').remove();
        }

        function removeMateri(button) {
            button.closest('.row').remove();
        }

        // Load existing kurikulum data
        function loadExistingKurikulum() {
            const curriculumJson = document.getElementById('curriculumJson').value;
                console.log('Loading existing kurikulum...');
                console.log('curriculumJson value:', curriculumJson);

            if (curriculumJson) {
                try {
                    const curriculum = JSON.parse(curriculumJson);

                    curriculum.forEach(section => {
                        accordionCount++;
                        let accordionContainer = document.getElementById('accordionContainer');
                        let accordionItem = document.createElement('div');
                        accordionItem.classList.add('card', 'mb-3');

                        let materiHtml = '';
                        if (section.materi && Array.isArray(section.materi)) {
                            section.materi.forEach(materi => {
                                materiHtml += `
                                <div class="row mb-2">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" placeholder="Nama Materi" name="materi_name" data-materi-name value="${materi.name || ''}">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="number" class="form-control" placeholder="JP" name="materi_jp" data-materi-jp value="${materi.jp || ''}">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger btn-sm" onclick="removeMateri(this)">Hapus</button>
                                    </div>
                                </div>
                                `;
                            });
                        }

                        accordionItem.innerHTML = `
                        <div class="card-header">
                            <input type="text" class="form-control mb-2" placeholder="Judul Section" name="section_title" data-section-title value="${section.title || ''}">
                            <button type="button" class="btn btn-sm btn-primary" onclick="addMateri(this)">+ Tambah Materi</button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="removeAccordion(this)">Hapus Section</button>
                        </div>
                        <div class="card-body materi-container">
                            ${materiHtml}
                        </div>
                        `;
                        accordionContainer.appendChild(accordionItem);
                    });
                } catch (error) {
                    // silent
                }
                } else {
                    // silent
            }
        }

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
            // Load existing kurikulum
            loadExistingKurikulum();
        });

        // Auto-generate JSON before submit
        document.getElementById('form').addEventListener('submit', function(e) {
            const curriculum = [];

            document.querySelectorAll('#accordionContainer > .card').forEach(section => {
                const sectionTitle = section.querySelector('[data-section-title]').value.trim();
                const materiList = [];

                section.querySelectorAll('.materi-container > .row').forEach(materi => {
                    const materiName = materi.querySelector('[data-materi-name]').value.trim();
                    const materiJp = parseInt(materi.querySelector('[data-materi-jp]').value.trim());

                    if (materiName && materiJp) {
                        materiList.push({
                            name: materiName,
                            jp: materiJp
                        });
                    }
                });

                if (sectionTitle && materiList.length > 0) {
                    curriculum.push({
                        title: sectionTitle,
                        materi: materiList
                    });
                }
            });

            const jsonString = JSON.stringify(curriculum, null, 2);
            document.getElementById('curriculumJson').value = jsonString;
        });
    </script>
@endsection
