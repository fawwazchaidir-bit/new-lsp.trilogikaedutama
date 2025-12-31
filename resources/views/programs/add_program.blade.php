@extends('layouts.admin.main')
@section('style')
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <!-- FilePond CSS -->
    <link href="https://unpkg.com/filepond@^4/dist/filepond.css" rel="stylesheet">
    <link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.css" rel="stylesheet">
    <style>
        body.theme-dark p {
            margin-bottom: 0rem;
            margin-top: 0;
        }

        /* Konsisten jarak label */
        .form-label {
            font-weight: 500;
            margin-bottom: 6px;
        }

        /* Jarak antar input */
        .form-control,
        .form-select {
            min-height: 42px;
        }

        /* Section spacing */
        .form-section {
            margin-bottom: 1.5rem;
        }

        /* Quill spacing */
        .ql-container {
            min-height: 220px;
        }

        /* FilePond styling */
        .filepond--root {
            margin-bottom: 0;
        }
    </style>
@endsection
@section('content')
    <section class="section">

        <div class="container-fluid">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h3>Add Program</h3>
                <div class="row g-4">
                    <div class="col-12">
                        <form id="form" action="{{ route('admin.program.store') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <div class="row">
                                
                                <div class="col-12">
                                    <div class="form-section">
                                        <label class="form-label">Title</label>
                                        <input type="text" name="title" class="form-control">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-section">
                                        <label class="form-label">Status</label>
                                        <div class="d-flex gap-2">
                                            <input type="radio" class="btn-check" name="status" id="status-active" value="active" checked>
                                            <label class="btn btn-outline-success" for="status-active">Active</label>

                                            <input type="radio" class="btn-check" name="status" id="status-inactive" value="inactive">
                                            <label class="btn btn-outline-secondary" for="status-inactive">Inactive</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-section">
                                        <label class="form-label">Tipe Pelaksanaan</label>
                                        <select name="tipe_pelaksanaan" class="form-select">
                                            <option value="online">Full Online</option>
                                            <option value="offline">Full Offline</option>
                                            <option value="hybrid">Hybrid (Online & Offline)</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-section">
                                        <label class="form-label">Kategori & Subkategori</label>
                                        <select name="category_id" class="form-select">
                                            <option value="">Pilih subkategori (opsional)</option>
                                            @foreach($categories as $parent)
                                                <optgroup label="{{ $parent->name }}">
                                                    @foreach($parent->children as $child)
                                                        <option value="{{ $child->id }}">{{ $child->name }}</option>
                                                    @endforeach
                                                </optgroup>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-section">
                                        <label class="form-label">Skema Sertifikasi (Unit Kompetensi)</label>
                                        <select name="schema_id" class="form-select">
                                            <option value="">Pilih skema (opsional)</option>
                                            @foreach(($schemas ?? []) as $schema)
                                                <option value="{{ $schema->id }}">{{ $schema->nomor }} - {{ $schema->judul }}</option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">Pilih skema untuk menampilkan Unit Kompetensi di halaman program</small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-section">
                                        <label class="form-label">Pendaftaran Mulai</label>
                                        <input type="date" name="start_date" class="form-control">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-section">
                                        <label class="form-label">Pendaftaran Selesai</label>
                                        <input type="date" name="end_date" class="form-control">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-section">
                                        <label class="form-label">Harga</label>
                                        <input type="text" name="harga" class="form-control">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-section">
                                        <label class="form-label" for="basicInput">Harga DP</label>
                                        <input type="text" name="harga_dp" class="form-control">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-section">
                                        <label class="form-label">Image (Thumbnail Program)</label>
                                        <input type="file" name="image" class="form-control">
                                    </div>
                                </div>

                                <!-- FilePond Content Images -->
                                <div class="col-12">
                                    <div class="form-section">
                                        <label class="form-label">Gambar Konten Program</label>
                                        <input type="file" id="content-images" name="content_images[]" multiple>
                                        <small class="text-muted">Upload gambar untuk ditampilkan di halaman detail program. Bisa upload multiple gambar.</small>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-section">
                                        <label class="form-label">Content (Deskripsi Program)</label>
                                        <div id="editor"></div>
                                        <textarea name="content" id="quill-content" hidden></textarea>
                                        <small class="text-muted">Tulis deskripsi program. Untuk gambar, gunakan input "Gambar Konten Program" di atas.</small>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-section">
                                        <label class="form-label" for="basicInput">Link</label>
                                        <input type="text" name="link" class="form-control">
                                    </div>
                                </div>
                                

                                <div class="col-12">
                                    <div class="form-section">
                                        <label class="form-label" for="meta_pixel_id">Meta Pixel ID</label>
                                        <input type="text" name="meta_pixel_id" id="meta_pixel_id" class="form-control" placeholder="Masukkan Pixel ID (opsional)">
                                        <small class="text-muted">Pixel ID khusus untuk tracking campaign program ini</small>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                

                                <div class="d-flex justify-content-end mt-4 gap-2">
                                    <a href="{{ route('admin.program.index') }}" class="btn btn-outline-secondary">
                                        Batal
                                    </a>
                                    <button type="submit" class="btn btn-primary px-4" id="submit-button">
                                        Simpan
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>
@endsection
@section('script')
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <!-- FilePond JS -->
    <script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.js"></script>
    <script src="https://unpkg.com/filepond@^4/dist/filepond.js"></script>
    <script>
        // Quill toolbar WITHOUT image and video buttons (disabled to prevent base64 storage)
        var toolbarOptions = [
            ['bold', 'italic', 'underline', 'strike'],
            ['blockquote', 'link'], // Removed 'image' and 'video'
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

        var quill = new Quill('#editor', {
            theme: 'snow',
            modules: {
                toolbar: toolbarOptions
            }
        });

        // Block paste image - only allow text paste
        document.querySelector('#editor').addEventListener('paste', function(e) {
            var items = (e.clipboardData || e.originalEvent.clipboardData).items;
            for (var i = 0; i < items.length; i++) {
                if (items[i].kind === 'file' && items[i].type.indexOf('image') !== -1) {
                    e.preventDefault();
                    alert('Untuk menambahkan gambar, gunakan fitur "Gambar Konten Program" di atas.');
                    return;
                }
            }
        });

        // Setup FilePond
        FilePond.registerPlugin(FilePondPluginImagePreview);
        
        var pond = FilePond.create(document.querySelector('#content-images'), {
            allowMultiple: true,
            maxFiles: 10,
            name: 'content_images', // This sets the field name for upload
            server: {
                process: {
                    url: '{{ route("admin.program.upload-content-image") }}',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                },
                revert: {
                    url: '{{ route("admin.program.delete-content-image") }}',
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                }
            },
            labelIdle: 'Drag & Drop gambar atau <span class="filepond--label-action">Browse</span>',
            acceptedFileTypes: ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'],
            maxFileSize: '5MB'
        });

        // Handle form submit
        document.querySelector('#form').addEventListener('submit', function(e) {
            // Get Quill content
            var quillContent = document.querySelector('#editor .ql-editor').innerHTML;
            document.querySelector('#quill-content').value = quillContent;
            
            // Remove any existing content_images hidden inputs first
            document.querySelectorAll('input[name="content_images[]"]').forEach(el => el.remove());
            
            // Get FilePond uploaded file paths
            var files = pond.getFiles();
            var uploadedPaths = files
                .filter(file => file.serverId && file.serverId.includes('program-content/'))
                .map(file => file.serverId);
            
            // Deduplicate paths using Set
            var uniquePaths = [...new Set(uploadedPaths)];
            
            console.log('Uploaded paths:', uniquePaths);
            
            // Create hidden inputs for each uploaded image path
            uniquePaths.forEach(function(path) {
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'content_images[]';
                input.value = path;
                document.querySelector('#form').appendChild(input);
            });
        });
    </script>
@endsection
