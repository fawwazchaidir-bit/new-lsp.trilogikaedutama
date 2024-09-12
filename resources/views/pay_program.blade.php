@extends('layouts.main')

@section('style')
<style>

</style>
@endsection

@section('content')
<section class="contact-us" id="top">
    <div class="container">
      <div class="d-flex justify-content-center align-items-center" style="height: 100vh;">
        <div class="card mb-3" style="max-width: 900px; width: 100%;">
          <div class="row g-0">
            <div class="col-md-4">
              <img src="{{asset('image/program/'.$program->image)}}" class="img-fluid rounded-start" alt="...">
            </div>
            <div class="col-md-8 d-flex flex-column justify-content-between"> <!-- Flexbox di sini untuk tata letak vertikal -->
              <div class="card-body d-flex flex-column justify-content-between h-100"> <!-- Tambahkan flex di card-body -->
                <div> <!-- Bagian konten atas -->
                  <h2 class="card-title">Keterangan</h2>
                  <h3 class="card-text">Pelatihan : {{ $program->title }}, Nama : ({{ $pesanProgram->nama }})</h3>
                </div>
                <div class="mt-auto"> <!-- Bagian untuk harga dan tombol di bawah -->
                  <h3 class="card-text">Total : <span>Rp. </span>{{ number_format($pesanProgram->harga, 0, ',', '.') }}</h3>
                  <button type="button" class="btn btn-outline-danger mt-2">Bayar Sekarang</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

        </div>
        <div class="row">
            <div class="col-lg-10 mt-5">
                <div class="d-flex justify-content-end">
                    <div class="card rounded-4 bg-white">
                        <div class="card-body">
                            <h3 class="card-title text-center">Rundown</h3>
                            <img src="{{asset('image/program/' . $program->rundown)}}" alt="QRIS" class="img-fluid">
                            <table>
                                <tbody>

                                </tbody>
                                <tfoot>

                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-5"></div>

    @endsection
