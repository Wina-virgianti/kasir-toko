@extends('layouts.main', ['title' => 'Laporan'])
@section('title-content')
    <i class="fas fa-print mr-2"></i>
    Laporan
@endsection

@section('content')
<div class="row">
    <div class="col-lg-6 col-xl-4">
        <form target="_blank" method="GET" action="{{ route('laporan.harian') }}">
            <div class="card card-orange card-outline">
                <div class="card-header">
                    <h3 class="card-title">Buat Laporan Harian</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Pilih Tanggal</label>
                        <input type="date" name="tanggal" class="form-control">
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-print mr-2"></i> Cetak
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="col-lg-6 col-xl-4">
        <form target="_blank" method="GET" action="{{ route('laporan.bulanan') }}">
            <div class="card card-orange card-outline">
                <div class="card-header">
                    <h3 class="card-title">Buat Laporan Bulanan</h3>
                </div>
                <div class="card-body">
                    <div class="form-group row">
                        <div class="col">
                            <label>Bulan</label>
                            <select name="bulan" class="form-control">
                                <option value="">Pilih Bulan</option>
                                @php
                                    $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei',
                                              'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                @endphp
                                @foreach ($bulan as $key => $value)
                                    <option value="{{ $key + 1 }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col">
                            <label>Tahun</label>
                            <select name="tahun" class="form-control">
                            <option value="">Pilih Tahun</option>
                            @php
                                $tahun = date('Y');
                                for ($i = $tahun; $i >= $tahun - 5; $i--) {
                                    echo "<option value='$i'>$i</option>";
                                }
                            @endphp
                        </select>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-print mr-2"></i> Cetak
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Form Laporan Keuntungan Harian -->
    <div class="col-lg-6 col-xl-4">
        <form target="_blank" method="GET" action="{{ route('laporan.keuntungan.harian') }}" onsubmit="return validateKeuntunganHarian()">
            <div class="card card-success card-outline">
                <div class="card-header">
                    <h3 class="card-title">Laporan Keuntungan Harian</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Pilih Tanggal</label>
                        <input type="date" name="tanggal" id="keuntungan_tanggal" class="form-control">
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-chart-line mr-2"></i> Lihat Keuntungan
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Form Laporan Keuntungan Bulanan -->
    <div class="col-lg-6 col-xl-4">
        <form target="_blank" method="GET" action="{{ route('laporan.keuntungan.bulanan') }}" onsubmit="return validateKeuntunganBulanan()">
            <div class="card card-success card-outline">
                <div class="card-header">
                    <h3 class="card-title">Laporan Keuntungan Bulanan</h3>
                </div>
                <div class="card-body">
                    <div class="form-group row">
                        <div class="col">
                            <label>Bulan</label>
                            <select name="bulan" id="keuntungan_bulan" class="form-control" required>
                                <option value="">Pilih Bulan</option>
                                @php
                                    $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei',
                                              'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                @endphp
                                @foreach ($bulan as $key => $value)
                                    <option value="{{ $key + 1 }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col">
                            <label>Tahun</label>
                            <select name="tahun" id="keuntungan_tahun" class="form-control" required>
                            <option value="">Pilih Tahun</option>
                            @php
                                $tahun = date('Y');
                                for ($i = $tahun; $i >= $tahun - 5; $i--) {
                                    echo "<option value='$i'>$i</option>";
                                }
                            @endphp
                        </select>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-chart-line mr-2"></i> Lihat Keuntungan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>


<script>
function validateKeuntunganBulanan() {
    const bulan = document.getElementById('keuntungan_bulan').value;
    const tahun = document.getElementById('keuntungan_tahun').value;
    if (!bulan || !tahun) {
        alert('Harap pilih bulan dan tahun terlebih dahulu!');
        return false;
    }
    return true;
}

function validateKeuntunganHarian() {
    const tanggal = document.getElementById('keuntungan_tanggal').value;
    if (!tanggal) {
        alert('Harap pilih tanggal terlebih dahulu!');
        return false;
    }
    return true;
}
</script>

@endsection