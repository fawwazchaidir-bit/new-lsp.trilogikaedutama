<div>
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <a href="{{ route('unit-kompetensi.index', $unit->schema_id) }}"
                            class="btn btn-secondary btn-sm mb-2">Kembali ke Unit Kompetensi</a>
                        <h5>Unit: {{ $unit->judul }}</h5>
                    </div>
                    <button class="btn btn-sm btn-success" wire:click="$dispatch('open-modal', 'modal-elemen')"
                        wire:click="$set('edit_elemen_id', null); $set('elemen_judul', '')"><i class="bi bi-plus"></i>
                        Tambah Elemen</button>
                </div>

                <div class="card-body">
                    @if($elemens->count() == 0)
                        <div class="alert alert-info">Belum ada Elemen Kompetensi.</div>
                    @endif

                    @foreach ($elemens as $elemen)
                        <div class="mb-4 border p-3 rounded">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="m-0"><strong>Elemen {{ $loop->iteration }} :</strong>
                                    {{ $elemen->judul }}</h6>
                                <div>
                                    <button wire:click="addKuk({{ $elemen->id }})" class="btn btn-sm btn-primary"
                                        title="Tambah KUK"><i class="bi bi-plus-circle"></i> KUK</button>
                                    <button wire:click="editElemen({{ $elemen->id }})" class="btn btn-sm btn-warning"
                                        title="Edit Elemen"><i class="bi bi-pencil"></i></button>
                                    <button wire:click="deleteElemen({{ $elemen->id }})"
                                        onsubmit="confirm('Yakin hapus elemen ini?') || event.stopImmediatePropagation()"
                                        class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                </div>
                            </div>

                            <!-- Table KUK -->
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mt-2 bg-white">
                                    <thead class="table-secondary">
                                        <tr>
                                            <th width="5%">No</th>
                                            <th>Kriteria Unjuk Kerja</th>
                                            <th width="15%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($elemen->kriteriaUnjukKerjas as $kuk)
                                            <tr>
                                                <td>{{ $loop->parent->iteration }}.{{ $loop->iteration }}</td>
                                                <td>{{ $kuk->pernyataan }}</td>
                                                <td>
                                                    <button wire:click="editKuk({{ $kuk->id }})"
                                                        class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></button>
                                                    <button wire:click="deleteKuk({{ $kuk->id }})"
                                                        onsubmit="confirm('Yakin hapus KUK ini?') || event.stopImmediatePropagation()"
                                                        class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center text-muted">Belum ada KUK</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Elemen -->
    <div class="modal fade" id="modal-elemen" tabindex="-1" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $edit_elemen_id ? 'Edit' : 'Tambah' }} Elemen Kompetensi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Judul Elemen</label>
                        <input type="text" class="form-control" wire:model="elemen_judul"
                            placeholder="Masukkan judul elemen">
                        @error('elemen_judul') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" wire:click="saveElemen">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal KUK -->
    <div class="modal fade" id="modal-kuk" tabindex="-1" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $edit_kuk_id ? 'Edit' : 'Tambah' }} Kriteria Unjuk Kerja</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Pernyataan KUK</label>
                        <textarea class="form-control" wire:model="kuk_pernyataan" rows="3"
                            placeholder="Masukkan pernyataan KUK..."></textarea>
                        @error('kuk_pernyataan') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" wire:click="saveKuk">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts via Window Events -->
    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('open-modal', (modalId) => {
                var modal = new bootstrap.Modal(document.getElementById(modalId));
                modal.show();
            });

            Livewire.on('close-modal', (modalId) => {
                var modalEl = document.getElementById(modalId);
                var modal = bootstrap.Modal.getInstance(modalEl);
                if (modal) {
                    modal.hide();
                } else {
                    $('#' + modalId).modal('hide');
                    $('.modal-backdrop').remove(); // jQuery fallback
                }
            });

            Livewire.on('notify', (message) => {
                Toastify({
                    text: message,
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: "right",
                }).showToast();
            });
        });
    </script>
</div>