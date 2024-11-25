@extends('layouts.admin.main')

@section('content')
<h1>Fb Ads</h1>

<a href="{{ route('fbAds.create') }}" class="btn btn-primary">Tambah</a>
<table class="table">
    <thead>
      <tr>
        <th scope="col">No</th>
        <th scope="col">Title</th>
        <th scope="col">Price</th>
        <th scope="col">Image</th>
        <th scope="col">Link</th>
        <th scope="col">Action</th>
      </tr>
    </thead>
    <tbody>
        @foreach ($fbAds as $fbads)
        <tr>
          <th scope="row">{{ $loop->iteration }}</th>
          <td>{{ $fbads->title }}</td>
          <td>{{ $fbads->price }}</td>
          <td><img src="{{ asset('storage/partner/' . $fbads->image) }}" alt="{{ $data->title }}" style="width: 100px;"></td>
          <td>{{ $fbads->link }}</td>
          <td>
            <a href="{{ route('partner.edit', $data->id) }}">Edit</a>
            <form onsubmit="return confirm('Hapus data ini?');" action="{{ route('partner.destroy', $data->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
            </form>
          </td>
        </tr>
        @endforeach
    </tbody>
  </table>
@endsection
