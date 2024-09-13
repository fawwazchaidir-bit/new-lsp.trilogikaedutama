@extends('layouts.main')
@section('meta')
<!-- csrf token -->
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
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
                                <h class="card-text">Total : <span>Rp. </span>{{ number_format($pesanProgram->harga, 0, ',', '.') }}</h>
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
    @section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{env('MIDTRANS_CLIENT_KEY')}}"></script>
    <script type="text/javascript">
        document.getElementById('pay-button').onclick = function() {
            // SnapToken acquired from previous step
            snap.pay('{{$pesanProgram->snap_token}}', {
                // Optional
                onSuccess: function(result) {
                    /* You may add your own js here, this is just example */
                    // document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);
                    Swal.fire({
                        title: 'Success',
                        text: 'Transaksi sukses silahkan cek email anda!',
                        icon: 'success',
                        confirmButtonText: 'Done!',
                        customClass: {
                            confirmButton: 'btn btn-success',
                        },
                        buttonsStyling: false,
                    });
                    fetch(`{{route('pay.success', $pesanProgram->id)}}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                //csrf token
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                        })
                        .then(response => response.json())
                        .then(data => {
                            console.log(data);
                        })
                        .catch(error => {
                            console.error('Error:', error);
                        });
                },
                // Optional
                onPending: function(result) {
                    /* You may add your own js here, this is just example */
                    // document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);
                    Swal.fire({
                        title: 'Pending',
                        text: 'Menunggu proses transaksi!',
                        icon: 'info',
                        confirmButtonText: 'Done!',
                        customClass: {
                            confirmButton: 'btn btn-info',
                        },
                        buttonsStyling: false,
                    });



                },
                // Optional
                onError: function(result) {
                    /* You may add your own js here, this is just example */
                    // document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);
                    Swal.fire({
                        title: 'Gagal',
                        text: 'Transaksi anda gagal silahkan coba lagi!',
                        icon: 'error',
                        confirmButtonText: 'Done!',
                        customClass: {
                            confirmButton: 'btn btn-danger',
                        },
                        buttonsStyling: false,
                    });


                }
            });
        };

        document.getElementById('sweetAlert').onclick = function() {
            Swal.fire({
                title: 'Gagal',
                text: 'Transaksi sukses silahkan cek email anda!',
                icon: 'info',
                confirmButtonText: 'Done!',
                customClass: {
                    confirmButton: 'btn btn-info',
                },
                buttonsStyling: false,
            })
        };
    </script>

    @endsection
    @section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{env('MIDTRANS_CLIENT_KEY')}}"></script>
    <script type="text/javascript">
        document.getElementById('pay-button').onclick = function() {
            // SnapToken acquired from previous step
            snap.pay('{{$pesanProgram->snap_token}}', {
                // Optional
                onSuccess: function(result) {
                    /* You may add your own js here, this is just example */
                    // document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);
                    Swal.fire({
                        title: 'Success',
                        text: 'Transaksi sukses silahkan cek email anda!',
                        icon: 'success',
                        confirmButtonText: 'Done!',
                        customClass: {
                            confirmButton: 'btn btn-success',
                        },
                        buttonsStyling: false,
                    });
                    fetch(`{{route('pay.success', $pesanProgram->id)}}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                //csrf token
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                        })
                        .then(response => response.json())
                        .then(data => {
                            console.log(data);
                        })
                        .catch(error => {
                            console.error('Error:', error);
                        });
                },
                // Optional
                onPending: function(result) {
                    /* You may add your own js here, this is just example */
                    // document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);
                    Swal.fire({
                        title: 'Pending',
                        text: 'Menunggu proses transaksi!',
                        icon: 'info',
                        confirmButtonText: 'Done!',
                        customClass: {
                            confirmButton: 'btn btn-info',
                        },
                        buttonsStyling: false,
                    });



                },
                // Optional
                onError: function(result) {
                    /* You may add your own js here, this is just example */
                    // document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);
                    Swal.fire({
                        title: 'Gagal',
                        text: 'Transaksi anda gagal silahkan coba lagi!',
                        icon: 'error',
                        confirmButtonText: 'Done!',
                        customClass: {
                            confirmButton: 'btn btn-danger',
                        },
                        buttonsStyling: false,
                    });


                }
            });
        };

        document.getElementById('sweetAlert').onclick = function() {
            Swal.fire({
                title: 'Gagal',
                text: 'Transaksi sukses silahkan cek email anda!',
                icon: 'info',
                confirmButtonText: 'Done!',
                customClass: {
                    confirmButton: 'btn btn-info',
                },
                buttonsStyling: false,
            })
        };
    </script>

    @endsection