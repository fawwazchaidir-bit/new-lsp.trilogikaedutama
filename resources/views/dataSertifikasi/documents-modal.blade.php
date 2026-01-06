@extends('layouts.admin.main')
@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">
                <i class="bi bi-file-earmark-check me-2"></i> Validasi Dokumen Persyaratan
            </h5>
        </div>
        <div class="card-content">
            <!-- Alert Notification -->
            <div id="alertContainer"></div>

            <h6 class="mb-3">Peserta: {{ $user_name }}</h6>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 35%;">Bukti Persyaratan</th>
                            <th style="width: 20%;" class="text-center">Ada</th>
                            <th style="width: 25%;" class="text-center">Memenuhi Syarat</th>
                            <th style="width: 20%;" class="text-center">Tidak Memenuhi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($documents as $doc)
                            <tr>
                                <td>
                                    <strong>{{ $doc['label'] }}</strong>
                                    @if ($doc['exists'] && $doc['id'])
                                        <br><small><a href="{{ route('download.document', $doc['id']) }}" target="_blank" class="text-primary"><i class="bi bi-download"></i> View Document</a></small>
                                    @else
                                        <br><small class="text-muted"><i class="bi bi-download"></i> View Document (Belum diupload)</small>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($doc['exists'])
                                        <i class="bi bi-check-circle text-success"></i>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($doc['id'])
                                        <button type="button" class="btn btn-sm btn-update-status {{ $doc['status'] === 'memenuhi_syarat' ? 'btn-success' : 'btn-outline-success' }}" 
                                            data-document-id="{{ $doc['id'] }}" 
                                            data-status="memenuhi_syarat">
                                            <i class="bi bi-check"></i>
                                        </button>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($doc['id'])
                                        <button type="button" class="btn btn-sm btn-update-status {{ $doc['status'] === 'tidak_memenuhi_syarat' ? 'btn-danger' : 'btn-outline-danger' }}" 
                                            data-document-id="{{ $doc['id'] }}" 
                                            data-status="tidak_memenuhi_syarat">
                                            <i class="bi bi-x"></i>
                                        </button>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route('data-sertifikasi.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    @push('scripts')
    <script>
        (function(){
            function showAlert(message, type = 'success'){
                const alertContainer = document.getElementById('alertContainer');
                const html = `
                    <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
                alertContainer.innerHTML = html;
                setTimeout(() => { alertContainer.innerHTML = ''; }, 5000);
            }

            const buttons = document.querySelectorAll('.btn-update-status');
            buttons.forEach(btn => {
                btn.addEventListener('click', function(e){
                    e.preventDefault();
                    const documentId = this.dataset.documentId;
                    const status = this.dataset.status;
                    const url = "{{ route('update.document.status') }}";
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

                    // disable while sending
                    this.disabled = true;

                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ document_id: documentId, status: status })
                    })
                    .then(async res => {
                        const data = await res.json().catch(()=>({}));
                        if(!res.ok){
                            const msg = data.message || data.error || 'Terjadi kesalahan saat memperbarui status';
                            showAlert(msg, 'danger');
                            throw new Error(msg);
                        }

                        // Success: update button styles
                        // Find sibling buttons in the same row and update classes
                        const row = btn.closest('tr');
                        if(row){
                            row.querySelectorAll('.btn-update-status').forEach(b => {
                                b.classList.remove('btn-success','btn-danger');
                                b.classList.remove('btn-outline-success','btn-outline-danger');
                                // apply default outline
                                if(b.dataset.status === 'memenuhi_syarat') b.classList.add('btn-outline-success');
                                if(b.dataset.status === 'tidak_memenuhi_syarat') b.classList.add('btn-outline-danger');
                            });

                            // apply active style to clicked button
                            if(status === 'memenuhi_syarat'){
                                btn.classList.remove('btn-outline-success');
                                btn.classList.add('btn-success');
                            } else {
                                btn.classList.remove('btn-outline-danger');
                                btn.classList.add('btn-danger');
                            }
                        }

                        const message = data.message || 'Status dokumen berhasil diperbarui';
                        showAlert(message, 'success');
                    })
                    .catch(err => {
                        console.error(err);
                    })
                    .finally(()=>{ btn.disabled = false; });
                });
            });
        })();
    </script>
    @endpush

@endsection
