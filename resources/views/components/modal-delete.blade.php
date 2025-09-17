<!-- Modal Delete Component -->
<div class="modal fade" id="modalDelete" tabindex="-1">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Hapus</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p>Apakah yakin akan dihapus?</p>
        <form action="#" method="POST" id="formDelete">
          @csrf
          @method('DELETE')
          <!-- bisa tambahkan elemen hidden jika perlu -->
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <!-- tombol submit form diubah menjadi tombol type submit -->
        <button type="submit" form="formDelete" class="btn btn-danger">Ya, Hapus!</button>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
  $(document).on('click', '.btn-delete', function() {
    const url = $(this).data('url');
    $('#formDelete').attr('action', url);
    $('#modalDelete').modal('show'); // opsional: supaya modal muncul jika belum muncul
  });
</script>
@endpush
