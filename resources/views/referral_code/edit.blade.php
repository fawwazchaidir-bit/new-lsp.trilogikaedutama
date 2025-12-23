@extends('layouts.admin.main')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Kode Referral</h3>
                    <hr style="border: 2px solid #94bde9;">
                </div>
                <div class="card-body">
                    <form action="{{ route('referral-code.update', $referralCode->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="code" class="form-label">Kode Referral <span class="text-danger">*</span></label>
                                <input type="text" class="form-control text-uppercase" id="code" name="code" 
                                    value="{{ old('code', $referralCode->code) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nama Promo <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" 
                                    value="{{ old('name', $referralCode->name) }}" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="type" class="form-label">Tipe <span class="text-danger">*</span></label>
                                <select class="form-select" id="type" name="type" required>
                                    <option value="discount" {{ old('type', $referralCode->type) == 'discount' ? 'selected' : '' }}>Diskon (Potongan Langsung)</option>
                                    <option value="cashback" {{ old('type', $referralCode->type) == 'cashback' ? 'selected' : '' }}>Cashback (Uang Kembali)</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="value" class="form-label">Nilai <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="value" name="value" 
                                    value="{{ old('value', $referralCode->value) }}" required min="0" step="0.01">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">&nbsp;</label>
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" id="is_percentage" name="is_percentage" 
                                        {{ old('is_percentage', $referralCode->is_percentage) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_percentage">
                                        Gunakan Persentase (%)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Sudah Dipakai</label>
                                <input type="text" class="form-control" value="{{ $referralCode->used_count }} kali" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">&nbsp;</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                        {{ old('is_active', $referralCode->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">
                                        Status Aktif
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Update
                            </button>
                            <a href="{{ route('referral-code.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
