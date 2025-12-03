
<a href="javascript:void(0)"
   class="btn btn-sm btn-success btn-edit-peserta"
   data-id="{{ $peserta->id }}"
   title="Edit Data">
    <i class="bi bi-pencil"></i>
</a>

<a href="javascript:void(0)"
   class="btn btn-sm btn-danger"
   onclick="deletePeserta({{ $peserta->id }})"
   title="Hapus Data">
    <i class="bi bi-trash"></i>
</a>
