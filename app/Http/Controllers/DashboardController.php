<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\User;
use App\Models\Stok; // Tambahkan import ini
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    function index()
    {
        $user = User::selectRaw('count(*) as jumlah')->first();
        $pelanggan = Pelanggan::selectRaw('count(*) as jumlah')->first();
        $kategori = Kategori::selectRaw('count(*) as jumlah')->first();
        $produk = Produk::selectRaw('count(*) as jumlah')->first();

        // Chart transaksi harian (existing code - tidak diubah)
        $penjualan = Penjualan::select(
            DB::raw('SUM(total) as jumlah_total'),
            DB::raw("DATE_FORMAT(tanggal, '%d/%m/%Y') tgl")
        )
            ->where('status', '!=', 'batal')
            ->whereMonth('tanggal', date('m'))
            ->whereYear('tanggal', date('Y'))
            ->groupBy('tgl')
            ->get();

        $nama_bulan = [
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];

        $label = 'Transaksi ' . $nama_bulan[date('m') - 1] . ' ' . date('Y');
        $labels = [];
        $data = [];

        foreach ($penjualan as $row) {
            $labels[] = substr($row->tgl, 0, 2);
            $data[] = $row->jumlah_total;
        }

        // === TAMBAHAN BARU: Chart Pengeluaran dan Pemasukan Bulanan ===
        
        // Data untuk 12 bulan terakhir
        $monthlyData = [];
        $monthlyLabels = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = date('Y-m', strtotime("-$i months"));
            $year = date('Y', strtotime("-$i months"));
            $month = date('m', strtotime("-$i months"));
            $monthName = $nama_bulan[$month - 1];
            
            // Pemasukan dari penjualan
            $pemasukan = Penjualan::where('status', '!=', 'batal')
                ->whereMonth('tanggal', $month)
                ->whereYear('tanggal', $year)
                ->sum('total');
            
            // Pengeluaran dari stok masuk
            $pengeluaran = Stok::join('produks', 'produks.id', '=', 'stoks.produk_id')
                ->whereMonth('stoks.tanggal', $month)
                ->whereYear('stoks.tanggal', $year)
                ->sum(DB::raw('stoks.jumlah * produks.harga_produk'));
            
            // Keuntungan bersih
            $keuntungan = $pemasukan - $pengeluaran;
            
            $monthlyLabels[] = $monthName . ' ' . $year;
            $monthlyData[] = [
                'pemasukan' => $pemasukan ?: 0,
                'pengeluaran' => $pengeluaran ?: 0,
                'keuntungan' => $keuntungan ?: 0
            ];
        }

        return view('welcome', [
            'user' => $user,
            'pelanggan' => $pelanggan,
            'kategori' => $kategori,
            'produk' => $produk,
            'cart' => [
                'label' => $label,
                'labels' => json_encode($labels),
                'data' => json_encode($data)
            ],
            // Data baru untuk chart bulanan
            'monthlyChart' => [
                'labels' => json_encode($monthlyLabels),
                'pemasukan' => json_encode(array_column($monthlyData, 'pemasukan')),
                'pengeluaran' => json_encode(array_column($monthlyData, 'pengeluaran')),
                'keuntungan' => json_encode(array_column($monthlyData, 'keuntungan'))
            ]
        ]);
    }
}