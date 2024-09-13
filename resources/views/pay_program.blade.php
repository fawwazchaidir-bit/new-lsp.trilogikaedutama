@extends('layouts.main')
@section('meta')
<!-- csrf token -->
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
@section('style')

<style>
    h2 {
        font-size: var(--font-size-h2);
        line-height: 1.2;
        margin-block: 0 0.5em;
    }

    table {
        border-collapse: collapse;
        inline-size: 100%;
    }

    .text-ket {
        font-size: 15px;
    }

    .mandiri {
        width: 100px;
    }

    .rounded-4 {
        border-radius: 1rem;
    }

    .text-secondary-2 {
        color: #343a40;
    }
</style>

@endsection

@section('content')
<section class="contact-us" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mt-5">
                <div class="d-flex justify-content-end">
                    <div class="card rounded-4 bg-white" style="width: 450px;">
                        <div class="card-body">
                            <h3 class="card-title text-center">Scan</h3>
                            <img src="{{ asset('image/qris.jpg') }}" alt="QRIS" class="img-fluid">
                            <table>
                                <tbody>
                                    <h1 class="text-ket mt-4">Keterangan</h1>
                                    <tr>
                                        <td colspan="2">
                                            <p class="fw-normal text-secondary-2">{{ $program->title }} ( {{ $pesanProgram->nama}} )</p>
                                        </td>
                                    </tr>

                                </tbody>
                                <tfoot>

                                    <tr class="fw-bold my-2">
                                        <td>Total : </td>
                                        <td class="text-end">Rp
                                            {{ number_format($pesanProgram->harga, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">NB : Bisa DP 50%</td>
                                    </tr>
                                </tfoot>
                            </table>
                            <button id="pay-button" class="btn btn-primary">Bayar Sekarang</button>
                            <button id="sweetAlert" class="btn btn-primary">sweetalert2</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mt-5">
                <div class="d-flex justify-content-start">
                    <div class="card rounded-4 bg-white" style="width: 450px;">
                        <div class="card-body">
                            <h3 class="card-title text-center">Transfer</h3>
                            <img style="width: 900px" src="{{ asset('image/bank_mandiri.jpg') }}" alt="Mandiri"
                                class="img-fluid">
                            <table>
                                <tbody>
                                    <h1 class="text-ket mt-4">Keterangan</h1>
                                    <tr>
                                        <td colspan="2">
                                            <p class="fw-normal text-secondary-2">{{ $program->title }} ( {{ $pesanProgram->nama}} )</p>
                                        </td>
                                    </tr>

                                </tbody>
                                <tfoot>

                                    <tr class="fw-bold my-2">
                                        <td>Total : </td>
                                        <td class="text-end">Rp
                                            {{ number_format($pesanProgram->harga, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">NB : Bisa DP 50%</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 mt-5">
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