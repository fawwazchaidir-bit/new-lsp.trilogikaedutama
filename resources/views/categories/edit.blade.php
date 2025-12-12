@extends('layouts.admin.main')
@section('content')
<section class="section">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h4 class="card-title mb-0">Edit Kategori</h4>
      <a href="{{ route('admin.categories.index') }}" class="btn btn-light btn-sm">Kembali</a>
    </div>
    <div class="card-body">
      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif
      <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
          <label class="form-label">Nama</label>
          <input type="text" name="name" class="form-control" value="{{ $category->name }}" placeholder="Nama kategori">
        </div>
        <div class="mb-3">
          <label class="form-label">Parent (opsional)</label>
          <select name="parent_id" class="form-select">
            <option value="">-- Tanpa Parent --</option>
            @foreach($parents as $p)
              <option value="{{ $p->id }}" {{ $category->parent_id == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
            @endforeach
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </form>
    </div>
  </div>
</section>
@endsection
