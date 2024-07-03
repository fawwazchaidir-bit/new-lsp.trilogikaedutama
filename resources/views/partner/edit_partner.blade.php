@extends('layouts.admin.main')

@section('content')
<form action="{{ route('partner.update', $partner->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <div class="mb-3">
      <label for="title" class="form-label">Title</label>
      <input type="text" class="form-control" name="title" id="title" value="{{ $partner->title}}">
    </div>
    <div class="mb-3">
        <label for="image" class="form-label">Image</label>
        <input class="form-control" name="image" type="file" id="image" value="{{ $partner->image}}">
        @error('title')
        <div class="alert alert-danger mt-2">
          {{ $message }}
        </div>
        @enderror
      </div>
      <div class="mb-3">
        <label for="slug" class="form-label">Slug</label>
        <input class="form-control" name="slug" type="text" id="slug" value="{{ $partner->slug }}">
        @error('title')
        <div class="alert alert-danger mt-2">
          {{ $message }}
        </div>
        @enderror
      </div>
    <div class="mb-3">
        <label for="content" class="form-label">Content</label>
        <input class="form-control" name="content" type="text" id="content" value="{{ $partner->content }}">
        @error('title')
        <div class="alert alert-danger mt-2">
          {{ $message }}
        </div>
        @enderror
      </div>
    <button type="submit" class="btn btn-primary">Submit</button>
  </form>
  @endsection
