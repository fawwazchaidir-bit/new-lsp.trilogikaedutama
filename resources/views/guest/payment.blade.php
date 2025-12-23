@extends('layouts.front.main')
@php
    use Carbon\Carbon;

    // Meta Pixel: InitiateCheckout event - user masuk halaman pembayaran
    $metaPixelEvent = 'InitiateCheckout';
    $metaPixelData = [
        'content_name' => $program->title,
        'content_ids' => [(string)$program->id],
        'content_type' => 'product',
        'value' => $pesanProgram->harga,
        'currency' => 'IDR',
        'num_items' => 1,
    ];

    $time = Carbon::parse($pesanProgram->created_at)->addHours(2)->isoFormat('YYYY-MM-DD HH:mm:ss');
    $check = true;
    if ($pesanProgram->status !== 'process_dp' && $pesanProgram->status !== 'process_full') {
        $check = false;
    }
@endphp
@section('meta')
    <!-- csrf token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
@section('content')
    <main class="main">
        <!-- Starter Section Section -->
        <section id="starter-section" class="starter-section section mt-5">
            <div class="container-fluid">
                <div class="row px-4 gap-3 justify-content-center">
                    <div class="col-12 col-lg-4 text-lg-end text-sm-center">
                        <img src="{{ asset('image/program/' . $program->image) }}" alt="" class="img-fluid rounded"
                            style="max-width: 400px">
                        {{-- <div class="card-body">
                                <div class="d-flex flex-column gap-2 justify-content-between">
                                    <h5 class="text-dark">{{ $program->title }}</h5>
                                    <div class="text-secondary" style="font-size: 15px; line-height: 20px;">
                                        <div>Atas nama : {{ $pesanProgram->nama }}</div>
                                        <div>Metode Pelaksanaan : Online</div>
                                    </div>
                                </div>
                            </div> --}}

                    </div>

                    <!-- payment -->
                    <div class="col-12 col-lg-7">
                        <div class="card border-0">
                            <div class="card-header text-bg-primary-2 rounded p-4">
                                <h2 class="card-title fw-bold">Payment</h2>
                                <div class="border-bottom border-2 my-2"></div>
                                <div class="d-flex justify-content-start gap-4">
                                    <h6 class="text-light">Nama:</h6>
                                    <h6 class="text-light">{{ $pesanProgram->nama }}</h6>
                                </div>
                                <div class="d-flex justify-content-start gap-4">
                                    <h6 class="text-light">Produk:</h6>
                                    <h6 class="text-light">{{ $program->title }}</h6>
                                </div>
                                <div class="d-flex justify-content-start gap-4">
                                    <h6 class="text-light">Waktu:</h6>
                                    <div id="countdown" class="text-center text-white"></div>
                                </div>
                                {{-- <div class="d-flex justify-content-start gap-4">
                                    <h6 class="text-light">Harga: &nbsp;</h6>
                                    <h6 class="text-light">Rp {{ number_format($pesanProgram->harga, 0, ',', '.') }}</h6>
                                </div> --}}
                                {{-- <div class="d-flex justify-content-between">
                                    <h6 class="text-light">Discount</h6>
                                    <h6 class="text-light">Rp 250.000</h6>
                                </div> --}}
                                <div class="border-bottom border-2 my-2"></div>
                                <div class="d-flex justify-content-between mt-3">
                                    <h5 class="text-light fw-bold">Total Harga</h5>
                                    <h5 class="text-light fw-bold">Rp {{ number_format($pesanProgram->harga, 0, ',', '.') }}
                                    </h5>
                                </div>
                                {{-- <div class="d-flex justify-content-between">
                                    <h5 class="text-light fw-bold">Harga DP</h5>
                                    <h5 class="text-light fw-bold">Rp 1.000.000</h5>
                                </div> --}}

                                <div class="mx-5 mt-3">
                                    {{-- <a href="" class="btn btn-light w-100 text-red fw-bold">Bayar sekarang</a> --}}

                                    <button class="btn btn-light text-red fw-bold w-100 mt-2" id="pay-button">Bayar
                                        sekarang</button>
                                    <p class="mt-3 text-center" style="font-size: 15px;">Petunjuk cara pembayaran klik <a
                                            href="{{ route('payment.method') }}"
                                            class="text-light text-decoration-underline" target="_blank">disini</a></p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>


    </main>
@endsection
@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ env('MIDTRANS_URI') }}" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

    <script text="type/javascript">
        let check = '{{ $check }}';
        if (check) {
            const countDownTime = new Date('{{ $time }}').getTime();
            const x = setInterval(function() {
                const now = new Date().getTime();

                const distance = countDownTime - now;
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                document.getElementById("countdown").innerHTML = "Selesaikan pembayaran dalam " + hours + "j " +
                    minutes + "m " + seconds + "d ";

                if (distance < 0) {
                    clearInterval(x);
                    document.getElementById("countdown").innerHTML = "Waktu habis";
                }
            }, 1000);

        }


        document.getElementById('pay-button').onclick = function() {
            // SnapToken acquired from previous step
            snap.pay('{{ $pesanProgram->snap_token }}', {
                // Optional
                onSuccess: function(result) {
                    /* You may add your own js here, this is just example */
                    // document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);

                    // Meta Pixel: Purchase event - pembayaran berhasil
                    if (typeof fbq !== 'undefined') {
                        fbq('track', 'Purchase', {
                            content_name: '{{ $program->title }}',
                            content_ids: ['{{ $program->id }}'],
                            content_type: 'product',
                            value: {{ $pesanProgram->harga }},
                            currency: 'IDR',
                            order_id: '{{ $pesanProgram->uuid }}'
                        });
                    }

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
                    fetch(`{{ route('pay.success', $pesanProgram->id) }}`, {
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
