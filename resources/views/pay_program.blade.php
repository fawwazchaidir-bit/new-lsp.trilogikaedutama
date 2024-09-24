@extends('layouts.main')
@section('meta')
<!-- csrf token -->
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
@section('style')

<style>

</style>

@endsection
@php
use Carbon\Carbon;

$time = Carbon::parse($pesanProgram->created_at)->addHours(2)->isoFormat('YYYY-MM-DD HH:mm:ss');
$check = true;
if($pesanProgram->status !== 'process_dp' && $pesanProgram->status !== 'process_full'){
$check = false;
}
@endphp
@section('content')
<section class="contact-us" id="top">
    <div class="container">
        <div class="d-flex justify-content-center align-items-center">
            <div class="col-10">
                <div class="card mb-3">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="{{asset('image/program/'.$program->image)}}" class="img-fluid rounded-start p-3" alt="...">
                        </div>
                        <div class="col-md-8 d-flex flex-column justify-content-between"> <!-- Flexbox di sini untuk tata letak vertikal -->
                            <div class="card-body d-flex flex-column justify-content-between"> <!-- Tambahkan flex di card-body -->
                                <div class=""> <!-- Bagian konten atas -->
                                    <h1 class="card-title">Payment Detail</h1>
                                </div>
                                <div class=""> <!-- Bagian untuk harga dan tombol di bawah -->
                                    <label for="" class="text-muted"> Program Pelatihan</label>
                                    <p class="card-text fw-bold">Pelatihan : {{ $program->title }}</p>
                                    <label for="" class="text-muted">Nama</label>
                                    <p class="card-text fw-bold">{{$pesanProgram->nama}}</p>

                                </div>
                                <div class="mt-3 d-grid gap-2">
                                    <div id="countdown" class="text-center text-primary fw-bold"></div>
                                    <button type="button" id="pay-button" class="btn btn-lg btn-primary ">Bayar Sekarang</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="d-flex justify-content-center align-items-center">
            <div class="col-lg-10 mt-2">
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
</section>


@endsection
@section('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{env('MIDTRANS_URI')}}" data-client-key="{{env('MIDTRANS_CLIENT_KEY')}}"></script>
<script type="text/javascript">
    const check = '{{ $check }}';
    if (check) {
        const countDownTime = new Date('{{ $time }}').getTime();
        const x = setInterval(function() {
            const now = new Date().getTime();

            const distance = countDownTime - now;
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById("countdown").innerHTML = "Selesaikan pembayaran dalam " + hours + "j " + minutes + "m " + seconds + "d ";

            if (distance < 0) {
                clearInterval(x);
                document.getElementById("countdown").innerHTML = "Waktu habis";
            }
        }, 1000);

    }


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