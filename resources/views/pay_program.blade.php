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
                                <div class="mt-3">
                                    <a href="https://wa.me/6285701246319/?text={{urlencode('Halo nama saya '.$pesanProgram->nama.' ingin membayar DP Rp 500.000 untuk program '.$program->title. ', Terimakasih ')}}" id="dp-button" class="btn btn-lg btn-outline-danger">DP Rp 500.000 </a>
                                    <b class="mx-5 text-center text-danger">Atau</b>
                                    <button type="button" id="pay-button" class="btn btn-lg btn-outline-danger ">Full Bayar</button>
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
    // document.getElementById('dp-button').onclick = function() {
    //     fetch(`{{route('down.payment.program', $pesanProgram->id)}}`, {
    //             method: 'PATCH',
    //             headers: {
    //                 'Content-Type': 'application/json',
    //                 //csrf token
    //                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //             },
    //         })
    //         .then(response => {
    //             if (response.ok) {
    //                 snap.pay('{{$pesanProgram->snap_token}}', {
    //                     // Optional
    //                     onSuccess: function(result) {
    //                         /* You may add your own js here, this is just example */
    //                         // document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);
    //                         Swal.fire({
    //                             title: 'Success',
    //                             text: 'Transaksi sukses silahkan cek email anda!',
    //                             icon: 'success',
    //                             confirmButtonText: 'Done!',
    //                             customClass: {
    //                                 confirmButton: 'btn btn-success',
    //                             },
    //                             buttonsStyling: false,
    //                         });
    //                         fetch(`{{route('pay.success', $pesanProgram->id)}}`, {
    //                                 method: 'POST',
    //                                 headers: {
    //                                     'Content-Type': 'application/json',
    //                                     //csrf token
    //                                     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //                                 },
    //                             })
    //                             .then(response => response.json())
    //                             .then(data => {
    //                                 console.log(data);
    //                             })
    //                             .catch(error => {
    //                                 console.error('Error:', error);
    //                             });
    //                     },
    //                     // Optional
    //                     onPending: function(result) {
    //                         /* You may add your own js here, this is just example */
    //                         // document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);
    //                         Swal.fire({
    //                             title: 'Pending',
    //                             text: 'Menunggu proses transaksi!',
    //                             icon: 'info',
    //                             confirmButtonText: 'Done!',
    //                             customClass: {
    //                                 confirmButton: 'btn btn-info',
    //                             },
    //                             buttonsStyling: false,
    //                         });



    //                     },
    //                     // Optional
    //                     onError: function(result) {
    //                         /* You may add your own js here, this is just example */
    //                         // document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);
    //                         Swal.fire({
    //                             title: 'Gagal',
    //                             text: 'Transaksi anda gagal silahkan coba lagi!',
    //                             icon: 'error',
    //                             confirmButtonText: 'Done!',
    //                             customClass: {
    //                                 confirmButton: 'btn btn-danger',
    //                             },
    //                             buttonsStyling: false,
    //                         });


    //                     }
    //                 });
    //             } else {
    //                 throw new Error('Network response was not ok');
    //             }
    //         })
    //         .then(data => {
    //             console.log(data);
    //         })
    //         .catch(error => {
    //             console.error('Error:', error);
    //         });
    // }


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