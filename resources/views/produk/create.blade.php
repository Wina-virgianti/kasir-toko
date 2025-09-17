@extends('layouts.main', ['title' => 'Produk'])

@section('title-content')
    <i class="fas fa-fa-box-open mr-2"></i>
    Produk
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-4 col-lg-6">
            <form method="POST" action="{{ route('produk.store') }}" class="card card-orange card-outline">
                <div class="card-header">
                    <h3 class="card-title">Buat Produk Baru</h3>
                </div>
                <div class="card-body">
                    @csrf
                    <div class="form-group">
                        <label>Kode Produk</label>
                        <x-input name="kode_produk" type="text" />
                    </div>
                    <div class="form-group">
                        <label>Nama Produk</label>
                        <x-input name="nama_produk" type="text" />
                    </div>
                    <div class="form-group">
                        <label>Harga Modal</label>
                        <input type="number" name="harga_modal" id="harga_modal" class="form-control" min="0" value="0" placeholder="Masukkan harga modal" oninput="hitungHargaJual()">
                    </div>
                    <div class="form-group">
                        <label>Persen Keuntungan (%)</label>
                        <input type="number" step="0.01" name="persen_keuntungan" id="persen_keuntungan" class="form-control" min="0" value="0" placeholder="Masukkan persen keuntungan" oninput="hitungHargaJual()">
                    </div>

                    <div class="form-group">
                        <label>Diskon (%)</label>
                        <input type="number" name="diskon" id="diskon" class="form-control" min="0" max="100" value="0" placeholder="Masukkan diskon" oninput="hitungHargaJual()">
                    </div>

                    <div class="form-group">
                        <label>Harga Jual (setelah keuntungan & diskon)</label>
                        <input type="text" id="harga_jual" class="form-control bg-light" readonly>
                        <input type="hidden" name="harga" id="harga_jual_value">
                    </div>

                    <div class="form-group">
                        <label>Kategori</label>
                        <x-select name="kategori_id" :options="$kategoris" />
                    </div>
                </div>
                <div class="card-footer form-inline">
                    <button type="submit" class="btn btn-primary">
                        Simpan Produk
                    </button>
                    <a href="{{ route('produk.index') }}" class="btn btn-secondary ml-auto">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

<script>
function hitungHargaJual() {
    const hargaModal = parseFloat(document.getElementById('harga_modal').value) || 0;
    const persenKeuntungan = parseFloat(document.getElementById('persen_keuntungan').value) || 0;
    const diskon = parseFloat(document.getElementById('diskon').value) || 0;

    // Hitung keuntungan
    const keuntungan = hargaModal * (persenKeuntungan / 100);
    const hargaDenganUntung = hargaModal + keuntungan;
    
    // Hitung diskon dari harga yang sudah termasuk keuntungan
    const potonganDiskon = hargaDenganUntung * (diskon / 100);
    const hargaFinal = Math.round(hargaDenganUntung - potonganDiskon);

    // Format sebagai mata uang
    const formatter = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    });

    // Update tampilan harga jual dan simpan nilai numerik untuk form
    document.getElementById('harga_jual').value = formatter.format(hargaFinal);
    document.getElementById('harga_jual_value').value = hargaFinal;
    
    // Update nilai input harga untuk disubmit
    document.querySelector('input[name="harga"]').value = hargaFinal;
}
</script>
@endsection