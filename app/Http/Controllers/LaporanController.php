<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use Carbon\Carbon;
use DB;

class LaporanController extends Controller
{
    public function index()
    {
        $tahun = date('Y'); 
        $max = 2030;        

        return view('laporan.form', compact('tahun', 'max'));
    }

    public function harian(Request $request)
    {
        $tanggal = $request->input('tanggal', now()->toDateString());

        $penjualan = DB::table('penjualans')
            ->leftJoin('pelanggans', 'pelanggans.id', '=', 'penjualans.pelanggan_id') // biar yang tanpa pelanggan tetap masuk
            ->leftJoin('users', 'users.id', '=', 'penjualans.user_id')
            ->select([
                'penjualans.id',
                DB::raw('penjualans.nomor_transaksi as no_transaksi'), // alias ->no_transaksi
                DB::raw('pelanggans.nama as nama_pelanggan'),
                DB::raw('users.username as kasir'),
                'penjualans.status',
                'penjualans.tanggal',
                'penjualans.total',
            ])
            ->whereDate('penjualans.tanggal', $tanggal)
            ->orderBy('penjualans.tanggal', 'asc')
            ->get();

        $totalBerhasil = $penjualan->where('status', 'Selesai')->sum('total');
        $totalSemua   = $penjualan->sum('total');

        return view('laporan.harian', compact('penjualan', 'tanggal', 'totalBerhasil', 'totalSemua'));
    }

    public function bulanan(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        // Array nama bulan
        $namaBulan = [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        // Query laporan
        $laporan = DB::table('penjualans')
            ->selectRaw('DATE(tanggal) as tanggal,
                         COUNT(*) as total_transaksi,
                         SUM(CASE WHEN status = "selesai" THEN 1 ELSE 0 END) as transaksi_berhasil,
                         SUM(CASE WHEN status = "batal" THEN 1 ELSE 0 END) as transaksi_batal,
                         SUM(CASE WHEN status = "selesai" THEN total ELSE 0 END) as total_berhasil,
                        SUM(CASE WHEN status = "batal" THEN total ELSE 0 END) as total_batal')

            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'asc')
            ->get();

        return view('laporan.bulanan', [
            'laporan' => $laporan,
            'bulan'   => $bulan,
            'tahun'   => $tahun
        ]);
    }

    // Method untuk Laporan Keuntungan Harian
    public function keuntunganHarian(Request $request)
    {
        $tanggal = $request->input('tanggal', now()->toDateString());

        // Cek nama tabel yang benar terlebih dahulu
        $detailTable = 'detail_penjualan'; // Coba singular dulu
        
        try {
            // Test query untuk cek apakah tabel ada
            DB::table($detailTable)->limit(1)->get();
        } catch (\Exception $e) {
            // Jika singular tidak ada, coba plural
            $detailTable = 'penjualan_details';
            try {
                DB::table($detailTable)->limit(1)->get();
            } catch (\Exception $e2) {
                // Jika keduanya tidak ada, gunakan data sederhana dari tabel penjualans saja
                return $this->keuntunganSederhana($tanggal, 'harian');
            }
        }

        // Query untuk mendapatkan data keuntungan harian
        $keuntungan = DB::table('penjualans')
            ->join($detailTable, 'penjualans.id', '=', $detailTable . '.penjualan_id')
            ->join('produks', $detailTable . '.produk_id', '=', 'produks.id')
            ->leftJoin('pelanggans', 'pelanggans.id', '=', 'penjualans.pelanggan_id')
            ->leftJoin('users', 'users.id', '=', 'penjualans.user_id')
            ->select([
                'penjualans.id',
                'penjualans.nomor_transaksi',
                DB::raw('pelanggans.nama as nama_pelanggan'),
                DB::raw('users.username as kasir'),
                'penjualans.status',
                'penjualans.tanggal',
                'penjualans.total as total_penjualan',
                DB::raw('SUM(' . $detailTable . '.quantity * produks.harga_produk) as total_modal'),
                DB::raw('SUM(' . $detailTable . '.quantity * ' . $detailTable . '.harga) as total_pendapatan'),
                DB::raw('SUM(' . $detailTable . '.quantity * ((' . $detailTable . '.harga) - produks.harga_produk)) as keuntungan'),
                DB::raw('AVG(produks.persen_keuntungan) as rata_persen_keuntungan')
            ])
            ->whereDate('penjualans.tanggal', $tanggal)
            ->where('penjualans.status', 'selesai')
            ->groupBy('penjualans.id', 'penjualans.nomor_transaksi', 'pelanggans.nama', 'users.username', 'penjualans.status', 'penjualans.tanggal', 'penjualans.total')
            ->orderBy('penjualans.tanggal', 'asc')
            ->get();

        return view('laporan.keuntungan', [
            'data' => $keuntungan,
            'tanggal' => $tanggal,
            'tipe' => 'harian'
        ]);
    }

    // Method untuk Laporan Keuntungan Bulanan
    public function keuntunganBulanan(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        // Cek nama tabel yang benar terlebih dahulu
        $detailTable = 'detail_penjualan'; // Coba singular dulu
        
        try {
            // Test query untuk cek apakah tabel ada
            DB::table($detailTable)->limit(1)->get();
        } catch (\Exception $e) {
            // Jika singular tidak ada, coba plural
            $detailTable = 'penjualan_details';
            try {
                DB::table($detailTable)->limit(1)->get();
            } catch (\Exception $e2) {
                // Jika keduanya tidak ada, gunakan data sederhana dari tabel penjualans saja
                return $this->keuntunganSederhana($bulan, 'bulanan', $tahun);
            }
        }

        // Query untuk mendapatkan data keuntungan bulanan (per hari)
        $keuntungan = DB::table('penjualans')
            ->join($detailTable, 'penjualans.id', '=', $detailTable . '.penjualan_id')
            ->join('produks', $detailTable . '.produk_id', '=', 'produks.id')
            ->selectRaw('DATE(penjualans.tanggal) as tanggal,
                         COUNT(DISTINCT penjualans.id) as total_transaksi,
                         SUM(' . $detailTable . '.quantity * produks.harga_produk) as total_modal,
                         SUM(' . $detailTable . '.quantity * ' . $detailTable . '.harga) as total_pendapatan,
                         SUM(' . $detailTable . '.quantity * ((' . $detailTable . '.harga) - produks.harga_produk)) as keuntungan,
                         AVG(produks.persen_keuntungan) as rata_persen_keuntungan')
            ->whereMonth('penjualans.tanggal', $bulan)
            ->whereYear('penjualans.tanggal', $tahun)
            ->where('penjualans.status', 'selesai')
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'asc')
            ->get();

        return view('laporan.keuntungan', [
            'data' => $keuntungan,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'tipe' => 'bulanan'
        ]);
    }

    // Method fallback jika tabel detail tidak ada
    private function keuntunganSederhana($periode, $tipe, $tahun = null)
    {
        if ($tipe == 'harian') {
            // Untuk harian, hitung keuntungan berdasarkan asumsi margin 30%
            $penjualan = DB::table('penjualans')
                ->leftJoin('pelanggans', 'pelanggans.id', '=', 'penjualans.pelanggan_id')
                ->leftJoin('users', 'users.id', '=', 'penjualans.user_id')
                ->select([
                    'penjualans.id',
                    'penjualans.nomor_transaksi',
                    DB::raw('pelanggans.nama as nama_pelanggan'),
                    DB::raw('users.username as kasir'),
                    'penjualans.status',
                    'penjualans.tanggal',
                    'penjualans.total as total_penjualan',
                    DB::raw('(penjualans.total * 0.7) as total_modal'), // Asumsi margin 30%
                    DB::raw('penjualans.total as total_pendapatan'),
                    DB::raw('(penjualans.total * 0.3) as keuntungan') // 30% keuntungan
                ])
                ->whereDate('penjualans.tanggal', $periode)
                ->where('penjualans.status', 'selesai')
                ->orderBy('penjualans.tanggal', 'asc')
                ->get();

            return view('laporan.keuntungan', [
                'data' => $penjualan,
                'tanggal' => $periode,
                'tipe' => 'harian'
            ]);
        } else {
            // Untuk bulanan
            if (!$periode || !$tahun) {
                return view('laporan.keuntungan', [
                    'data' => collect([]),
                    'bulan' => $periode,
                    'tahun' => $tahun,
                    'tipe' => 'bulanan'
                ]);
            }

            $keuntungan = DB::table('penjualans')
                ->selectRaw('DATE(tanggal) as tanggal,
                             COUNT(*) as total_transaksi,
                             SUM(total * 0.7) as total_modal,
                             SUM(total) as total_pendapatan,
                             SUM(total * 0.3) as keuntungan')
                ->whereMonth('tanggal', $periode)
                ->whereYear('tanggal', $tahun)
                ->where('status', 'selesai')
                ->groupBy('tanggal')
                ->orderBy('tanggal', 'asc')
                ->get();

            return view('laporan.keuntungan', [
                'data' => $keuntungan,
                'bulan' => $periode,
                'tahun' => $tahun,
                'tipe' => 'bulanan'
            ]);
        }
    }
}