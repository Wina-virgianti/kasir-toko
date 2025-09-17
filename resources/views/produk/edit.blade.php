@extends('layouts.main', ['title' => 'Produk'])

@section('title-content')
    <i class="fas fa-box-open mr-2"></i>
    Produk
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-4 col-lg-6">
            <form method="POST" class="card card-orange card-outline"
                action="{{ route('produk.update', ['produk' => $produk->id]) }}">
                <div class="card-header">
                    <h3 class="card-title">Ubah Produk</h3>
                </div>
                <div class="card-body">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label>Kode Produk</label>
                        <x-input name="kode_produk" type="text" :value="$produk->kode_produk" />
                    </div>
                    <div class="form-group">
                        <label>Nama Produk</label>
                        <x-input name="nama_produk" type="text" :value="$produk->nama_produk" />
                    </div>
                    <div class="form-group">
                        <label>Harga Modal</label>
                        <input type="number" name="harga_modal" id="harga_modal" class="form-control" min="0" value="{{ $produk->harga_produk }}" oninput="hitungHargaJual()">
                    </div>
                    <div class="form-group">
                        <label>Persen Keuntungan (%)</label>
                        <input type="number" step="0.01" name="persen_keuntungan" id="persen_keuntungan" class="form-control" min="0" value="{{ $produk->persen_keuntungan }}" oninput="hitungHargaJual()">
                    </div>
                    <div class="form-group">
                        <label>Diskon (%)</label>
                        <input type="number" name="diskon" id="diskon" class="form-control" min="0" max="100" value="{{ $produk->diskon }}" oninput="hitungHargaJual()">
                    </div>
                    <div class="form-group">
                        <label>Harga Jual (setelah keuntungan & diskon)</label>
                        <input type="text" id="harga_jual" class="form-control bg-light" readonly>
                        <input type="hidden" name="harga" id="harga_jual_value">
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <x-select name="kategori_id" :options="$kategoris" :value="$produk->kategori_id" />
                    </div>
                </div>
        <div class="card-footer form-inline">
        <button type="submit" class="btn btn-primary">
        Update Produk
        </button>
        <a href="{{ route('produk.index') }}" class="btn btn-secondary ml-auto"> Batal
    </a> 
    </div>
</div>
    </div>
 </form>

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

// Hitung harga jual saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    hitungHargaJual();
});
</script>
@endsection