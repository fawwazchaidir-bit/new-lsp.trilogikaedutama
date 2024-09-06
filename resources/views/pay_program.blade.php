@extends('layouts.main')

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
.rounded-4{
    border-radius: 1rem;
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
                            <tr>
                                <h1 class="text-ket mt-4">Keterangan</h1>
                                <h2 class="text-black mt-2">{{ $program->title }}</h2>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td>Total</td>
                                <td align="right">{{ number_format($pesanProgram->harga, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mt-5">
            <div class="d-flex justify-content-start">
            <div class="card rounded-4 bg-white" style="width: 450px;">
                <div class="card-body">
                  <h3 class="card-title text-center">Transfer</h3>
                  <img style="width: 900px" src="{{ asset('image/bank_mandiri.jpg') }}" alt="Mandiri" class="img-fluid">
                  <table>
                    <tbody>
                        <tr>
                            <h1 class="text-ket mt-4">Keterangan</h1>
                            <h2 class="text-black mt-2">{{ $program->title }}</h2>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>Total</td>
                            <td align="right">{{ number_format($pesanProgram->harga, 0, ',', '.') }}</td>
                        </tr>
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
