<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>FR.IA.01 Ceklis Observasi Praktik</h4>
                <p>Asesi: <strong>{{ $asesmen->user->name ?? 'Nama Peserta' }}</strong></p>
                <p>Skema: <strong>{{ $asesmen->schema->judul ?? '-' }}</strong></p>
            </div>
            
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('admin.fr-ia-01.store', $asesmen->id) }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label>TUK (Tempat Uji Kompetensi)</label>
                        <input type="text" name="tuk_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Tanggal Asesmen</label>
                        <input type="date" name="tanggal_asesmen" class="form-control" required>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>KUK</th>
                                    <th>K (Kompeten)</th>
                                    <th>BK (Belum Kompeten)</th>
                                    <th>Penilaian Lanjut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($units as $unit)
                                    <tr class="table-primary">
                                        <td colspan="4">
                                            <strong>Unit Kompetensi:</strong> {{ $unit->kode }} - {{ $unit->judul }}
                                        </td>
                                    </tr>
                                    @foreach($unit->elemenKompetensis as $elemenKomp)
                                        <tr class="table-secondary">
                                            <td colspan="4"><strong>Elemen:</strong> {{ $elemenKomp->judul }}</td>
                                        </tr>
                                        @foreach($elemenKomp->kriteriaUnjukKerjas as $kuk)
                                            <tr>
                                                <td>{{ $kuk->pernyataan }}</td>
                                                <td class="text-center">
                                                    <input type="radio" name="kuk[{{ $kuk->id }}]" value="1" required>
                                                </td>
                                                <td class="text-center">
                                                    <input type="radio" name="kuk[{{ $kuk->id }}]" value="0" required>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control form-control-sm" name="penilaian_lanjut[{{ $kuk->id }}]">
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mb-3">
                        <label>Catatan Asesor</label>
                        <textarea name="catatan_asesor" class="form-control"></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Rekomendasi Akhir</label>
                        <select name="is_kompeten" class="form-select" required>
                            <option value="1">Kompeten (K)</option>
                            <option value="0">Belum Kompeten (BK)</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Laporan Asesmen</button>
                </form>
            </div>
        </div>
    </div>
</div>
