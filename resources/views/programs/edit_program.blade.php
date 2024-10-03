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
            <form id="form" action="{{route('program.update', $program->id)}}" method="post"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <label for="basicInput">Title</label>
                            <input type="text" value="{{$program->title}}" name="title" class="form-control">
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="form-group">
                            <label for="basicInput">Mulai</label>
                            <input type="date" value="{{$program->start_date}}" name="start_date" class="form-control">
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label for="basicInput">Selesai</label>
                            <input type="date" value="{{$program->end_date}}" name="end_date" class="form-control">
                        </div>
                    </div>

                    <div class="col-4">
                        <label for="basicInput">Status</label>
                        <div class="d-flex">
                            <input type="radio" class="btn-check" name="status" id="success-outlined" autocomplete="off" value="active" {{$program->status == 'active' ? 'checked' : ''}}>
                            <label class="btn btn-outline-success me-2" for="success-outlined">Active</label>

                            <input type="radio" class="btn-check" name="status" id="secondary-outlined" autocomplete="off" value="inactive" {{$program->status == 'inactive' ? 'checked' : ''}}>
                            <label class="btn btn-outline-secondary" for="secondary-outlined">Inactive</label>
                        </div>
                    </div>


                    <div class="col-12">
                        <div class="form-group">
                            <label for="basicInput">Content</label>
                            <div id="editor" style="height: 240px;">{!!$program->content!!}
                            </div>
                            <textarea name="content" id="quill-content" hidden></textarea>
                        </div>
                    </div>
                    <div class="col-12">
                        <table class="table">
                            <tr>
                                <td><img src="{{asset('/image/program/' . $program->image)}}" class="img-fluid"
                                        style="width: 50%;" alt="">
                                </td>
                                <td><img src="{{asset('/image/program/' . $program->rundown)}}" class="img-fluid"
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
                        <input type="text" value="{{$program->harga}}" name="harga" class="form-control">
                    </div>
                    <div class="col-6">
                        <label for="basicInput">Link</label>
                        <input type="text" value="{{$program->link}}" name="link" class="form-control">
                    </div>
                    <div class="col-6">
                        <label for="basicInput">Harga DP</label>
                        <input type="text" value="{{$program->harga_dp}}" name="harga_dp" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="d-flex justify-content-end mt-3">
                        <button class="btn btn-primary me-2" id="submit-button" type="submit">Simpan</button>
                        <a class="btn btn-primary" href="{{route('program.index')}}" type="submit">Kembali</a>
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
    var quill = new Quill('#editor', {
        theme: 'snow',
        modules: {
            toolbar: toolbarOptions
        }
    });

    // Tambahkan event listener ke form untuk mengisi nilai input teks saat formulir dikirim
    document.querySelector('#form').addEventListener('submit', function() {
        // Dapatkan isi dari editor Quill.js
        var quillContent = document.querySelector('#editor .ql-editor').innerHTML;

        // Set nilai input teks dengan konten dari Quill.js
        document.querySelector('#quill-content').value = quillContent;
    });
</script>
@endsection
