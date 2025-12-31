@extends('layouts.admin.main')
@section('style')
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <style>
        body.theme-dark p { margin-bottom: 0rem; margin-top: 0; }
    </style>
@endsection

@section('content')
    {{-- <section class="section">
        <div class="container-fluid">
        <div class="row">
            <div class="col-12 d-flex align-items-center justify-content-between mt-2 mb-3">
                <h5 class="mb-0">Edit Program</h5>
                <a href="{{ route('admin.program.schedules.index', $program->id) }}" class="btn btn-outline-primary btn-sm">Kelola Jadwal</a>
            </div>
            <div class="col-12">
                @php
                    $firstSchedule = $program->schedules()->orderBy('start_time')->first();
                    $prefillStart = old('start_date', $program->start_date ? \Carbon\Carbon::parse($program->start_date)->format('Y-m-d') : ($firstSchedule ? \Carbon\Carbon::parse($firstSchedule->start_time)->format('Y-m-d') : ''));
                    $prefillEnd = old('end_date', $program->end_date ? \Carbon\Carbon::parse($program->end_date)->format('Y-m-d') : ($firstSchedule ? \Carbon\Carbon::parse($firstSchedule->end_time)->format('Y-m-d') : ''));
                @endphp
                <form id="form" action="{{ route('admin.program.update', $program->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="row g-3"> --}}
    <section class="section">
    <div class="container-fluid">

        <div class="card shadow-sm mb-4">
            <div class="card-body">

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 class="mb-0">Edit Program</h5>
                    <a href="{{ route('admin.program.schedules.index', $program->id) }}"
                       class="btn btn-warning">
                       {{-- class="btn btn-outline-primary btn-sm"> --}}
                        Kelola Jadwal
                    </a>
                </div>
                @php
                    $firstSchedule = $program->schedules()->orderBy('start_time')->first();
                    $prefillStart = old('start_date', $program->start_date ? \Carbon\Carbon::parse($program->start_date)->format('Y-m-d') : ($firstSchedule ? \Carbon\Carbon::parse($firstSchedule->start_time)->format('Y-m-d') : ''));
                    $prefillEnd = old('end_date', $program->end_date ? \Carbon\Carbon::parse($program->end_date)->format('Y-m-d') : ($firstSchedule ? \Carbon\Carbon::parse($firstSchedule->end_time)->format('Y-m-d') : ''));
                @endphp
                <form id="form"
                      action="{{ route('admin.program.update', $program->id) }}"
                      method="post"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="title">Title</label>
                                <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $program->title) }}">
                            </div>
                        </div>

                        <div class="col-4">
                            <label>Status</label>
                            <div class="d-flex">
                                <input type="radio" class="btn-check" name="status" id="status-active" value="active" autocomplete="off" {{ old('status', $program->status) === 'active' ? 'checked' : '' }}>
                                <label class="btn btn-outline-success me-2" for="status-active">Active</label>

                                <input type="radio" class="btn-check" name="status" id="status-inactive" value="inactive" autocomplete="off" {{ old('status', $program->status) === 'inactive' ? 'checked' : '' }}>
                                <label class="btn btn-outline-secondary" for="status-inactive">Inactive</label>
                            </div>
                        </div>

                        <div class="col-4">
                            <div class="form-group">
                                <label for="tipe_pelaksanaan">Tipe Pelaksanaan</label>
                                <select name="tipe_pelaksanaan" id="tipe_pelaksanaan" class="form-select">
                                    <option value="online" {{ old('tipe_pelaksanaan', $program->tipe_pelaksanaan) === 'online' ? 'selected' : '' }}>Full Online</option>
                                    <option value="offline" {{ old('tipe_pelaksanaan', $program->tipe_pelaksanaan) === 'offline' ? 'selected' : '' }}>Full Offline</option>
                                    <option value="hybrid" {{ old('tipe_pelaksanaan', $program->tipe_pelaksanaan) === 'hybrid' ? 'selected' : '' }}>Hybrid (Online & Offline)</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="category_id">Kategori & Subkategori</label>
                                <select name="category_id" id="category_id" class="form-select">
                                    <option value="">Pilih subkategori (opsional)</option>
                                    @foreach(($categories ?? []) as $parent)
                                        <optgroup label="{{ $parent->name }}">
                                            @foreach($parent->children as $child)
                                                <option value="{{ $child->id }}" {{ (string) old('category_id', $program->category_id) === (string) $child->id ? 'selected' : '' }}>{{ $child->name }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="schema_id">Skema Sertifikasi (Unit Kompetensi)</label>
                                <select name="schema_id" id="schema_id" class="form-select">
                                    <option value="">Pilih skema (opsional)</option>
                                    @foreach(($schemas ?? []) as $schema)
                                        <option value="{{ $schema->id }}" {{ (string) old('schema_id', $program->schema_id) === (string) $schema->id ? 'selected' : '' }}>{{ $schema->nomor }} - {{ $schema->judul }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Pilih skema untuk menampilkan Unit Kompetensi di halaman program</small>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-group">
                                <label for="start_date">Pendaftaran Mulai</label>
                                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $prefillStart }}">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label for="end_date">Pendaftaran Selesai</label>
                                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ $prefillEnd }}">
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="harga">Harga</label>
                                <input type="text" name="harga" id="harga" class="form-control" value="{{ old('harga', $program->harga) }}">
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="image">Image Program</label>
                            <input type="file" class="form-control" name="image" id="image">
                            @if(!empty($program->image))
                                <div class="mt-2"><img src="{{ asset('image/program/'.$program->image) }}" alt="Preview Image" style="max-height:120px"></div>
                            @endif
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label>Content</label>
                                <div id="editor" style="min-height: 240px;"></div>
                                <input type="hidden" id="content-old" value="{{ old('content', $program->content) }}">
                                <textarea name="content" id="quill-content" hidden></textarea>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="link">Link</label>
                                <input type="text" name="link" id="link" class="form-control" value="{{ old('link', $program->link) }}">
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="harga_dp">Harga DP</label>
                                <input type="text" name="harga_dp" id="harga_dp" class="form-control" value="{{ old('harga_dp', $program->harga_dp) }}">
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="meta_pixel_id">Meta Pixel ID</label>
                                <input type="text" name="meta_pixel_id" id="meta_pixel_id" class="form-control" value="{{ old('meta_pixel_id', $program->meta_pixel_id) }}" placeholder="Masukkan Pixel ID (opsional)">
                                <small class="text-muted">Pixel ID khusus untuk tracking campaign program ini</small>
                            </div>
                        </div>

                        <div class="col-12 d-flex justify-content-between">
                            <a class="btn btn-light" href="{{ route('admin.program.index') }}">Kembali</a>
                            <button class="btn btn-primary" id="submit-button" type="submit">Simpan</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>

    </div>
    </section>
@endsection

@section('script')
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <script>
        let toolbarOptions = [
            ['bold', 'italic', 'underline', 'strike'],
            ['blockquote', 'link', 'image', 'video'],
            [{'list': 'ordered'}, {'list': 'bullet'}],
            [{'header': [1, 2, 3, 4, 5, 6, false]}],
            [{'align': []}],
        ];

        function resizeImage(file, maxWidth = 1080, maxHeight = 1080, quality = 0.9) {
            return new Promise((resolve, reject) => {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var img = new Image();
                    img.onload = function() {
                        var canvas = document.createElement('canvas');
                        var ctx = canvas.getContext('2d');
                        var width = img.width; var height = img.height;
                        if (width > height) { if (width > maxWidth) { height = Math.round((height * maxWidth) / width); width = maxWidth; } }
                        else { if (height > maxHeight) { width = Math.round((width * maxHeight) / height); height = maxHeight; } }
                        canvas.width = width; canvas.height = height; ctx.drawImage(img, 0, 0, width, height);
                        resolve(canvas.toDataURL('image/jpeg', quality));
                    };
                    img.onerror = reject; img.src = e.target.result;
                };
                reader.onerror = reject; reader.readAsDataURL(file);
            });
        }

        var quill = new Quill('#editor', {
            theme: 'snow',
            modules: { toolbar: { container: toolbarOptions, handlers: {
                image: function() {
                    var choice = prompt('Pilih:\n1 = Upload gambar dari komputer\n2 = Embed dari URL/link gambar\n\nMasukkan 1 atau 2:');
                    if (choice === '1') {
                        var input = document.createElement('input'); input.type = 'file'; input.accept = 'image/*'; input.click();
                        input.onchange = async function() { var file = input.files[0]; if (file) { try { var resized = await resizeImage(file); var range = quill.getSelection(); quill.insertEmbed(range.index, 'image', resized); } catch(e) { alert('Gagal memproses gambar'); } } };
                    } else if (choice === '2') {
                        var url = prompt('Masukkan URL gambar:'); if (url) { var range = quill.getSelection(); quill.insertEmbed(range.index, 'image', url); }
                    }
                },
                video: function() {
                    var url = prompt('Masukkan URL embed (YouTube, Vimeo, atau iframe html):');
                    if (!url) return; var range = quill.getSelection();
                    if (url.includes('youtube.com') || url.includes('youtu.be')) { var id = url.split('v=')[1] || url.split('youtu.be/')[1]; if (id) { id = id.split('&')[0]; quill.insertEmbed(range.index, 'video', 'https://www.youtube.com/embed/' + id); } }
                    else if (url.includes('vimeo.com')) { var vid = url.split('vimeo.com/')[1]; if (vid) quill.insertEmbed(range.index, 'video', 'https://player.vimeo.com/video/' + vid); }
                    else { quill.insertEmbed(range.index, 'video', url); }
                }
            }}}
        });

        var oldContent = document.getElementById('content-old').value; if (oldContent) { quill.root.innerHTML = oldContent; }

        document.querySelector('#editor').addEventListener('paste', async function(e) {
            var items = (e.clipboardData || e.originalEvent.clipboardData).items;
            for (var i = 0; i < items.length; i++) {
                if (items[i].kind === 'file' && items[i].type.indexOf('image') !== -1) {
                    e.preventDefault(); var file = items[i].getAsFile(); try { var resized = await resizeImage(file); var range = quill.getSelection(); quill.insertEmbed(range.index, 'image', resized); } catch(e) { alert('Gagal memproses gambar'); }
                }
            }
        });

        document.getElementById('form').addEventListener('submit', function() {
            document.getElementById('quill-content').value = quill.root.innerHTML;
        });
    </script>
@endsection
