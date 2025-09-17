@extends('layouts.laporan', ['title' => 'Laporan Harian'])

@section('title-content')
<i class="fas fa-calendar-day mr-2"></i> Laporan Harian
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                
                <!-- Header -->
                <div style="text-align: center; margin-bottom: 2rem;">
                    <h2 style="font-size: 2rem; font-weight: 700; color: #333; margin-bottom: 0.5rem;">
                        Laporan Harian
                    </h2>
                    <p style="color: #666; margin: 0; font-size: 1rem;">
                        Tanggal: {{ request('tanggal') ? \Carbon\Carbon::parse(request('tanggal'))->format('d/m/Y') : date('d/m/Y') }}
                    </p>
                </div>

                <!-- Table -->
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; margin-bottom: 2rem;">
                        <thead>
                            <tr style="background: #f8f9fa;">
                                <th style="padding: 12px; border: 1px solid #dee2e6;">No</th>
                                <th style="padding: 12px; border: 1px solid #dee2e6;">No. Transaksi</th>
                                <th style="padding: 12px; border: 1px solid #dee2e6;">Nama Pelanggan</th>
                                <th style="padding: 12px; border: 1px solid #dee2e6;">Kasir</th>
                                <th style="padding: 12px; border: 1px solid #dee2e6;">Status</th>
                                <th style="padding: 12px; border: 1px solid #dee2e6;">Waktu</th>
                                <th style="padding: 12px; border: 1px solid #dee2e6; text-align: right;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $no = 1;
                                $totalBerhasil = 0;
                                $jumlahBerhasil = 0;
                                $jumlahBatal = 0;
                            @endphp

                            @forelse($penjualan ?? [] as $item)
                                @php
                                    $isBatal = (isset($item->status) && $item->status == 'batal');
                                    if($isBatal) {
                                        $jumlahBatal++;
                                    } else {
                                        $jumlahBerhasil++;
                                        $totalBerhasil += $item->total ?? 0;
                                    }
                                @endphp
                                
                                <tr style="@if($isBatal) background: #f8f9fa; text-decoration: line-through; opacity: 0.6; @endif">
                                    <td style="padding: 12px; border: 1px solid #dee2e6;">{{ $no++ }}</td>
                                    <td style="padding: 12px; border: 1px solid #dee2e6;">{{ $item->nomor_transaksi 
                                        ?? $item->no_transaksi 
                                        ?? $item->kode 
                                        ?? 'TRX-' . str_pad($item->id, 5, '0', STR_PAD_LEFT) }}</td>
                                    <td style="padding: 12px; border: 1px solid #dee2e6;">{{ $item->pelanggan->nama ?? $item->nama_pelanggan ?? '-' }}</td>
                                    <td style="padding: 12px; border: 1px solid #dee2e6;">{{ $item->user->name ?? $item->user->nama ?? 'Administrator' }}</td>
                                    <td style="padding: 12px; border: 1px solid #dee2e6;">
                                        @if($isBatal)
                                            <span style="background: #dc3545; color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem;">
                                                Batal
                                            </span>
                                        @else
                                            <span style="background: #28a745; color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem;">
                                                Selesai
                                            </span>
                                        @endif
                                    </td>
                                    <td style="padding: 12px; border: 1px solid #dee2e6;">
                                        {{ isset($item->tanggal) ? \Carbon\Carbon::parse($item->tanggal)->format('H:i:s') : '-' }}
                                    </td>
                                    <td style="padding: 12px; border: 1px solid #dee2e6; text-align: right;">
                                        {{ number_format($item->total ?? 0, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="padding: 12px; text-align: center; border: 1px solid #dee2e6;">Tidak ada transaksi</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr style="background: #f1f3f5; font-weight: bold;">
                                <td colspan="6" style="padding: 12px; border: 1px solid #dee2e6; text-align: right;">
                                    Jumlah Transaksi Berhasil
                                </td>
                                <td style="padding: 12px; border: 1px solid #dee2e6; text-align: right;">
                                    {{ number_format($totalBerhasil, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Ringkasan -->
                <div style="margin-top: 1rem; font-size: 0.95rem; color: #444;">
                    <p><strong>Total Transaksi:</strong> {{ $no-1 }}</p>
                    <p><strong>Berhasil:</strong> {{ $jumlahBerhasil }}</p>
                    <p><strong>Batal:</strong> {{ $jumlahBatal }}</p>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
