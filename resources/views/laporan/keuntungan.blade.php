@extends('layouts.laporan')

@section('content')
    @if($tipe == 'harian')
        <h3 class="text-center mb-4">Laporan Keuntungan Harian</h3>
        
        @if(!$tanggal)
            <div class="alert alert-warning text-center">
                <i class="fas fa-exclamation-triangle"></i>
                <strong>Peringatan!</strong><br>
                Silakan pilih tanggal terlebih dahulu untuk melihat laporan keuntungan harian.
            </div>
            <div class="text-center">
                <a href="{{ url()->previous() }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Form
                </a>
            </div>
        @else
            <p>
                Tanggal : {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
            </p>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. Transaksi</th>
                        <th>Pelanggan</th>
                        <th>Kasir</th>
                        <th>Waktu</th>
                        <th>Modal</th>
                        <th>Pendapatan</th>
                        <th>Keuntungan</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $no = 1;
                        $totalModal = 0;
                        $totalPendapatan = 0;
                        $totalKeuntungan = 0;
                    @endphp

                    @forelse ($data as $row)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $row->nomor_transaksi }}</td>
                            <td>{{ $row->nama_pelanggan ?? '-' }}</td>
                            <td>{{ $row->kasir ?? 'Administrator' }}</td>
                            <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('H:i:s') }}</td>
                            <td class="text-right">{{ number_format($row->total_modal, 0, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($row->total_pendapatan, 0, ',', '.') }}</td>
                            <td class="text-right {{ $row->keuntungan < 0 ? 'text-danger' : 'text-success' }}">
                                {{ number_format($row->keuntungan, 0, ',', '.') }}
                            </td>
                        </tr>

                        @php
                            $totalModal += $row->total_modal;
                            $totalPendapatan += $row->total_pendapatan;
                            $totalKeuntungan += $row->keuntungan;
                        @endphp
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada data transaksi pada tanggal ini</td>
                        </tr>
                    @endforelse

                    @if(count($data) > 0)
                        <tr class="font-weight-bold bg-light">
                            <td colspan="5" class="text-center">TOTAL</td>
                            <td class="text-right">{{ number_format($totalModal, 0, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                            <td class="text-right {{ $totalKeuntungan < 0 ? 'text-danger' : 'text-success' }}">
                                {{ number_format($totalKeuntungan, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>

            <h5 class="mt-4">Ringkasan Keuntungan Harian</h5>
            <table>
                <tr>
                    <td style="width:200px">Total Transaksi</td>
                    <td>: {{ count($data) }}</td>
                </tr>
                <tr>
                    <td>Total Modal</td>
                    <td>: {{ number_format($totalModal, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Total Pendapatan</td>
                    <td>: {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td><strong>Total Keuntungan</strong></td>
                    <td>: <strong class="{{ $totalKeuntungan < 0 ? 'text-danger' : 'text-success' }}">
                        {{ number_format($totalKeuntungan, 0, ',', '.') }}
                    </strong></td>
                </tr>
                @if($data->isNotEmpty() && isset($data[0]->rata_persen_keuntungan))
                <tr>
                    <td>Rata-rata Persen Keuntungan</td>
                    <td>: {{ number_format($data[0]->rata_persen_keuntungan, 2) }}%</td>
                </tr>
                @endif
            </table>
        @endif

    @elseif($tipe == 'bulanan')
        <h3 class="text-center mb-4">Laporan Keuntungan Bulanan</h3>
        
        @if(!$bulan || !$tahun)
            <div class="alert alert-warning text-center">
                <i class="fas fa-exclamation-triangle"></i>
                <strong>{{ $error ?? 'Silakan pilih bulan dan tahun terlebih dahulu untuk melihat laporan keuntungan bulanan.' }}</strong>
            </div>
            <div class="text-center">
                <a href="{{ url()->previous() }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Form
                </a>
            </div>
        @else
            <p>
                Bulan : {{ \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y') }}
            </p>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Total Transaksi</th>
                        <th>Modal</th>
                        <th>Pendapatan</th>
                        <th>Keuntungan</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $no = 1;
                        $totalTransaksi = 0;
                        $totalModal = 0;
                        $totalPendapatan = 0;
                        $totalKeuntungan = 0;
                    @endphp

                    @forelse ($data as $row)
                        @php
                            $margin = $row->total_pendapatan > 0 ? ($row->keuntungan/$row->total_pendapatan)*100 : 0;
                        @endphp
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d F Y') }}</td>
                            <td>{{ $row->total_transaksi }}</td>
                            <td class="text-right">{{ number_format($row->total_modal, 0, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($row->total_pendapatan, 0, ',', '.') }}</td>
                            <td class="text-right {{ $row->keuntungan < 0 ? 'text-danger' : 'text-success' }}">
                                {{ number_format($row->keuntungan, 0, ',', '.') }}
                            </td>
                        </tr>

                        @php
                            $totalTransaksi += $row->total_transaksi;
                            $totalModal += $row->total_modal;
                            $totalPendapatan += $row->total_pendapatan;
                            $totalKeuntungan += $row->keuntungan;
                        @endphp
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data transaksi pada periode ini</td>
                        </tr>
                    @endforelse

                    @if(count($data) > 0)
                        @php
                            $totalMargin = $totalPendapatan > 0 ? ($totalKeuntungan/$totalPendapatan)*100 : 0;
                        @endphp
                        <tr class="font-weight-bold bg-light">
                            <td colspan="2" class="text-center">TOTAL</td>
                            <td>{{ $totalTransaksi }}</td>
                            <td class="text-right">{{ number_format($totalModal, 0, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                            <td class="text-right {{ $totalKeuntungan < 0 ? 'text-danger' : 'text-success' }}">
                                {{ number_format($totalKeuntungan, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>

            <h5 class="mt-4">Ringkasan Keuntungan Bulanan</h5>
            <table>
                <tr>
                    <td style="width:200px">Total Hari Transaksi</td>
                    <td>: {{ count($data) }} hari</td>
                </tr>
                <tr>
                    <td>Total Transaksi</td>
                    <td>: {{ $totalTransaksi }}</td>
                </tr>
                <tr>
                    <td>Total Modal</td>
                    <td>: {{ number_format($totalModal, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Total Pendapatan</td>
                    <td>: {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td><strong>Total Keuntungan</strong></td>
                    <td>: <strong class="{{ $totalKeuntungan < 0 ? 'text-danger' : 'text-success' }}">
                        {{ number_format($totalKeuntungan, 0, ',', '.') }}
                    </strong></td>
                </tr>
                @if($data->isNotEmpty() && isset($data[0]->rata_persen_keuntungan))
                <tr>
                    <td>Rata-rata Persen Keuntungan</td>
                    <td>: {{ number_format($data[0]->rata_persen_keuntungan, 2) }}%</td>
                </tr>
                @endif
            </table>
        @endif
    @endif
@endsection