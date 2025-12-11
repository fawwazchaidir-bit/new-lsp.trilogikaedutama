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
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">New Program</h4>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
                <form id="form" action="{{ route('program.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="basicInput">Title</label>
                                <input type="text" name="title" class="form-control">
                            </div>
                        </div>
                        <!-- Program-level start/end removed: use schedules (batches) to define dates -->
                        <div class="col-12">
                            <div class="form-group">
                                <label for="basicInput">harga</label>
                                <input type="text" name="harga" class="form-control">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="basicInput">Image</label>
                                <input type="file" name="image" class="form-control">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="basicInput">Content</label>
                                <div id="editor" style="height: 240px;">
                                </div>
                                <textarea name="content" id="quill-content" hidden></textarea>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="rundown">Rundown</label>
                                <input type="file" id="rundown" name="rundown" class="form-control">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="basicInput">Link</label>
                                <input type="text" name="link" class="form-control">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="basicInput">Harga DP</label>
                                <input type="text" name="harga_dp" class="form-control">
                            </div>
                        </div>
                        <div class="col-12">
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

                            <h5>Kurikulum</h5>
                            <div id="accordionContainer"></div>

                            <button type="button" class="btn btn-success my-3" onclick="addAccordion()">+ Tambah Section
                                (Accordion)</button>

                            <!-- Hidden Input untuk JSON -->
                            <input type="hidden" name="curriculum" id="curriculumJson">

                            <button type="submit" class="btn btn-primary">Simpan Course</button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="d-flex justify-content-end">
                            <button class="btn btn-primary" id="submit-button" type="submit">Simpan</button>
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
        var toolbarOptions = [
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
        // custom image handler for uploading images to server
        function quillImageHandler() {
            // First, allow embedding by URL
            const urlInput = prompt('Masukkan URL gambar (atau kosongkan untuk memilih file dari komputer):');
            if (urlInput && urlInput.trim() !== '') {
                const range = quill.getSelection(true);
                quill.insertEmbed(range.index, 'image', urlInput.trim());
                quill.setSelection(range.index + 1);
                return;
            }

            // If no URL provided, fall back to file upload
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
            // match URLs ending with image extensions (allow query params and encoded chars)
            return /https?:\/\/[^\s]+\.(?:png|jpe?g|gif|svg|webp)(?:[\?&][^\s]*)?$/i.test(url.trim());
        }

        // Replace a found URL range with an image embed
        function replaceUrlWithImage(url, indexStart, urlLength) {
            try {
                quill.deleteText(indexStart, urlLength);
                quill.insertEmbed(indexStart, 'image', url.trim());
                quill.setSelection(indexStart + 1);
            } catch (err) {
                console.error('replaceUrlWithImage error', err);
            }
        }

        // Paste handler: try to extract plain text or fallback to html, convert image URLs
        quill.root.addEventListener('paste', function(e) {
            const clipboard = (e.clipboardData || window.clipboardData);
            const text = clipboard.getData('text') || '';
            const html = clipboard.getData('text/html') || '';

            // prefer plain text if it looks like a single image URL
            if (text && isImageUrl(text)) {
                e.preventDefault();
                const range = quill.getSelection(true) || { index: quill.getLength() };
                quill.insertEmbed(range.index, 'image', text.trim());
                quill.setSelection(range.index + 1);
                return;
            }

            // if html contains an <img> tag, let Quill handle it (it will embed)
            if (html && /<img[^>]+src=["']([^"']+)["']/i.test(html)) {
                // do nothing special; allow default behavior
                return;
            }

            // Otherwise let Quill handle paste normally; the text-change handler below will catch typed/pasted URLs
        });

        // Text-change handler: convert typed or pasted URLs followed by whitespace/newline into images
        quill.on('text-change', function(delta, oldDelta, source) {
            // handle both user typing and paste (Quill may use 'api' for some paste flows)
            try {
                const sel = quill.getSelection(true);
                if (!sel) return;
                const index = sel.index;
                if (index === 0) return;

                // Check a window of text before the cursor for a URL
                const windowSize = 400; // reasonable limit
                const start = Math.max(0, index - windowSize);
                const textBefore = quill.getText(start, index - start);
                // find last URL in the window
                const urlMatch = textBefore.match(/(https?:\/\/[^\s\)\"']+\.(?:png|jpe?g|gif|svg|webp)(?:\?[^\s\)]*)?)(?:\s|$|\)|\"|')/i);
                if (urlMatch) {
                    const url = urlMatch[1];
                    const matchIndexInWindow = textBefore.lastIndexOf(url);
                    const absoluteIndex = start + matchIndexInWindow;
                    // replace only if it's not already an embed at that position
                    replaceUrlWithImage(url, absoluteIndex, url.length);
                }
            } catch (err) {
                console.error('text-change handler error', err);
            }
        });

        // Tambahkan event listener ke form untuk mengisi nilai input teks saat formulir dikirim
        document.querySelector('#form').addEventListener('submit', function() {
            // Dapatkan isi dari editor Quill.js
            var quillContent = document.querySelector('#editor .ql-editor').innerHTML;

            // Set nilai input teks dengan konten dari Quill.js
            document.querySelector('#quill-content').value = quillContent;
        });



        let accordionCount = 0;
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

        // Auto-add one empty schedule on create page for better UX
        document.addEventListener('DOMContentLoaded', function() {
            // Only auto-add if container is empty and we're on the add page (form with method POST)
            const createForm = document.querySelector('form#form');
            if (createForm && createForm.method.toLowerCase() === 'post') {
                // if no existing schedule rows, add one
                if (!document.getElementById('schedulesContainer').hasChildNodes()) addSchedule();
            }
        });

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

        // (removed legacy scheduleBlock functions in favor of schedules[] inputs)

        // Auto-generate JSON before submit
        document.getElementById('courseForm').addEventListener('submit', function(e) {
            const curriculum = [];
            document.querySelectorAll('#accordionContainer > .card').forEach(section => {
                const sectionTitle = section.querySelector('[data-section-title]').value.trim();
                const materiList = [];

                section.querySelectorAll('.materi-container > .row').forEach(materi => {
                    const materiName = materi.querySelector('[data-materi-name]').value.trim();
                    const materiJp = parseInt(materi.querySelector('[data-materi-jp]').value
                        .trim());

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

            document.getElementById('curriculumJson').value = JSON.stringify(curriculum, null, 2);
            // console.log(JSON.stringify(curriculum, null, 2)); // Debug JSON result
        });
    </script>
@endsection
