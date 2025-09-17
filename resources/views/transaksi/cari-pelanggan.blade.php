<form action="" method="get" id="formCariPelanggan">
    <div class="input-group">
        <input type="text" class="form-control" placeholder="Nama Pelanggan" id="searchPelanggan">
        <div class="input-group-append">
            <button type="submit" class="btn btn-primary">
                Cari
            </button>
        </div>
    </div>
</form>

<table class="table table-sm mt-3">
    <thead>
        <tr>
            <th colspan="2" class="border-0">Hasil Pencarian :</th>
        </tr>
    </thead>
    <tbody id="resultPelanggan"></tbody>
</table>

<!-- Modal untuk menambah pelanggan baru -->
<div class="modal fade" id="modalTambahPelanggan" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pelanggan Baru</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="formTambahPelanggan">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="namaPelangganBaru">Nama Pelanggan *</label>
                        <input type="text" class="form-control" id="namaPelangganBaru" name="nama" required maxlength="100">
                    </div>
                    <div class="form-group">
                        <label for="alamatPelangganBaru">Alamat</label>
                        <textarea class="form-control" id="alamatPelangganBaru" name="alamat" maxlength="500"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="teleponPelangganBaru">Nomor Telepon</label>
                        <input type="text" class="form-control" id="teleponPelangganBaru" name="nomor_tlp" maxlength="14">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(function() {
        $('#formCariPelanggan').submit(function(e) {
            e.preventDefault();
            const search = $('#searchPelanggan').val().trim();
            if (search.length >= 3) {
                fetchCariPelanggan(search);
            } else {
                $('#resultPelanggan').html('<tr><td colspan="2" class="text-center text-muted">Masukkan minimal 3 karakter untuk mencari</td></tr>');
            }
        });

        // Form tambah pelanggan baru
        $('#formTambahPelanggan').submit(function(e) {
            e.preventDefault();
            tambahPelangganBaru();
        });

        // Set nama pelanggan dari pencarian ke form modal
        $('#modalTambahPelanggan').on('show.bs.modal', function() {
            const searchTerm = $('#searchPelanggan').val().trim();
            $('#namaPelangganBaru').val(searchTerm);
        });
    });

    function fetchCariPelanggan(search) {
        $.getJSON("/transaksi/pelanggan", {
            search: search
        })
        .done(function(response) {
            $('#resultPelanggan').html('');
            
            if (response.found) {
                // Tampilkan hasil pencarian
                response.data.forEach(item => {
                    addResultPelanggan(item);
                });
            } else {
                // Tampilkan pesan tidak ditemukan dan tombol tambah
                const notFoundRow = `<tr>
                    <td class="text-center text-muted">Data pelanggan tidak ditemukan</td>
                    <td class="text-center">
                        <a href="{{ route('pelanggan.create', ['redirect' => 'transaksi']) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-plus"></i> Buat Pelanggan Baru
                        </a>
                    </td>
                </tr>`;
                $('#resultPelanggan').append(notFoundRow);
            }
        })
        .fail(function() {
            $('#resultPelanggan').html('<tr><td colspan="2" class="text-center text-danger">Terjadi kesalahan saat mencari data</td></tr>');
        });
    }

    function addResultPelanggan(item) {
        const { id, nama } = item;

        const btn = `<button type="button" class="btn btn-xs btn-success" onclick="addPelanggan(${id})">
            <i class="fas fa-check mr-1"></i> Pilih
        </button>`;

        const row = `<tr>
            <td>${nama}</td>
            <td class="text-right">${btn}</td>
        </tr>`;

        $('#resultPelanggan').append(row);
    }

    function addPelanggan(id) {
        $.post("/transaksi/pelanggan", {
            id: id,
            _token: $('meta[name="csrf-token"]').attr('content')
        })
        .done(function(response) {
            fetchCart();
            $('#searchPelanggan').val(''); // Bersihkan input pencarian
            $('#resultPelanggan').html(''); // Bersihkan hasil pencarian
        })
        .fail(function() {
            alert('Gagal memilih pelanggan. Silakan coba lagi.');
        });
    }

    function bukaModalTambahPelanggan() {
        $('#modalTambahPelanggan').modal('show');
    }

    function tambahPelangganBaru() {
        const formData = $('#formTambahPelanggan').serialize();
        
        $.post("/transaksi/pelanggan/store", formData + '&_token=' + $('meta[name="csrf-token"]').attr('content'))
        .done(function(response) {
            // Tutup modal
            $('#modalTambahPelanggan').modal('hide');
            
            // Reset form
            $('#formTambahPelanggan')[0].reset();
            
            // Refresh pencarian dengan nama yang baru ditambahkan
            const namaBaru = $('#namaPelangganBaru').val();
            $('#searchPelanggan').val(namaBaru);
            fetchCariPelanggan(namaBaru);
            
            // Tampilkan pesan sukses
            alert('Pelanggan berhasil ditambahkan!');
        })
        .fail(function(xhr) {
            let errorMessage = 'Terjadi kesalahan saat menambah pelanggan.';
            
            if (xhr.responseJSON && xhr.responseJSON.errors) {
                const errors = xhr.responseJSON.errors;
                errorMessage = Object.values(errors).flat().join('\n');
            }
            
            alert(errorMessage);
        });
    }
</script>
@endpush