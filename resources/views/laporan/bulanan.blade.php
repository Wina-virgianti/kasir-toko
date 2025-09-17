@extends('layouts.laporan')

@section('content')
    <h3 class="text-center mb-4">Laporan Bulanan</h3>
    <p>
        Bulan : {{ \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y') }}
    </p>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Total Transaksi</th>
                <th>Transaksi Berhasil</th>
                <th>Transaksi Batal</th>
                <th>Total (Berhasil)</th>
                <th>Total (Batal)</th>
            </tr>
        </thead>
        <tbody>
            @php
                $no = 1;
                $jumlahTransaksi = 0;
                $jumlahBerhasil = 0;
                $jumlahBatal = 0;
                $totalPendapatan = 0;
            @endphp

            @foreach ($laporan as $row)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $row->tanggal }}</td>
                    <td>{{ $row->total_transaksi }}</td>
                    <td>{{ $row->transaksi_berhasil }}</td>
                    <td>{{ $row->transaksi_batal }}</td>
                    <td>{{ number_format($row->total_berhasil, 0, ',', '.') }}</td>
                    <td>{{ number_format($row->total_batal, 0, ',', '.') }}</td>
                </tr>

                @php
                    $jumlahTransaksi += $row->total_transaksi;
                    $jumlahBerhasil  += $row->transaksi_berhasil;
                    $jumlahBatal     += $row->transaksi_batal;
                    $totalPendapatan += $row->total_berhasil; // ✅ pakai konsisten huruf kecil
                @endphp
            @endforeach  <!-- ✅ tutup foreach -->

            <tr>
                <td colspan="2" class="text-center"><b>Jumlah Total</b></td>
                <td><b>{{ $jumlahTransaksi }}</b></td>
                <td><b>{{ $jumlahBerhasil }}</b></td>
                <td><b>{{ $jumlahBatal }}</b></td>
                <td><b>{{ number_format($totalPendapatan, 0, ',', '.') }}</b></td>
                <td><b>{{ number_format($laporan->sum('total_batal'), 0, ',', '.') }}</b></td>
            </tr>
        </tbody>
    </table>

    <h5 class="mt-4">Ringkasan Bulanan</h5>
    <table>
        <tr>
            <td style="width:200px">Total Transaksi</td>
            <td>: {{ $jumlahTransaksi }}</td>
        </tr>
        <tr>
            <td>Transaksi Berhasil</td>
            <td>: {{ $jumlahBerhasil }}</td>
        </tr>
        <tr>
            <td>Transaksi Batal</td>
            <td>: {{ $jumlahBatal }}</td>
        </tr>
        <tr>
            <td><strong>Total Pendapatan</strong></td>
            <td>: <strong>{{ number_format($totalPendapatan, 0, ',', '.') }}</strong></td>
        </tr>
    </table>
@endsection
