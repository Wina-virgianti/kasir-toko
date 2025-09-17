<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetilPenjualan;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\User;
use Cart;

class TransaksiController extends Controller
{
    public function index (Request $request)
    {
        $search = $request->search;

        $penjualans = Penjualan::join('users', 'users.id', 'penjualans.user_id')
            ->join('pelanggans', 'pelanggans.id', 'penjualans.pelanggan_id')
            ->select('penjualans.*', 'users.username as nama_kasir', 'pelanggans.nama as nama_pelanggan')
            ->orderBy('id', 'desc')
            ->when($search, function ($q, $search) {
                return $q->where('nomor_transaksi', 'like', "%{$search}%");
            })
            ->paginate();

    if ($search) $penjualans->appends (['search' => $search]);
        return view('transaksi.index', [ 
            'penjualans' => $penjualans
        ]); 
    
    }
    public function create (Request $request)
    {
        return view('transaksi.create', [ 
            'nama_kasir' => $request->user()->nama, 
            'tanggal' => date('d F Y') 
        ]);
}
    public function store (Request $request)
    {
        $request->validate([
            'pelanggan_id' => ['required', 'exists:pelanggans,id'], 
            'cash' => ['required', 'numeric', 'gte:total_bayar']
        ], [], [ 
            'pelanggan_id' => 'pelanggan'
        ]);

        $user = $request->user();
        $lastPenjualan = Penjualan::orderBy('id', 'desc')->first();

        $cart = Cart::name($user->id);
        $cartDetails = $cart->getDetails();

        $total = $cartDetails->get('total');
        $kembalian = $request->cash - $total;

        $no = $lastPenjualan ? $lastPenjualan->id + 1 : 1;
        $no = sprintf("%04d", $no);

        $penjualan = Penjualan::create([
            'user_id' => $user->id, 
            'pelanggan_id' => $request->pelanggan_id, 
            'nomor_transaksi' => date('Ymd'). $no, 
            'tanggal' => date('Y-m-d H:i:s'), 
            'total' => $total, 
            'tunai' => $request->cash, 
            'kembalian' => $kembalian,
            'pajak' => $cartDetails->get('tax_amount'),
            'subtotal' => $cartDetails->get('subtotal')
        ]);

        $allItems = $cartDetails->get('items');

        foreach ($allItems as $key => $value) { 
            $item = $allItems->get($key);

        DetilPenjualan::create([
            'penjualan_id' => $penjualan->id,
            'produk_id' => $item->id, 
            'jumlah' => $item->quantity,
            'harga_produk' => $item->price,
            'subtotal' => $item->subtotal,
        ]);

        $produk = Produk::find($item->id);
    if ($produk) {
        $produk->stok -= $item->quantity;
        $produk->save();
    }
    
    }
    
    $cart->destroy();

    return redirect()->route('transaksi.show', ['transaksi' => $penjualan->id]);
}
    public function show (Request $request, Penjualan $transaksi)
    {
        $pelanggan = Pelanggan::find($transaksi->pelanggan_id);
        $user = User::find($transaksi->user_id);
        $detilPenjualan = DetilPenjualan::join('produks', 'produks.id', 'detil_penjualans.produk_id')
            ->select('detil_penjualans.*', 'produks.nama_produk', 'produks.harga_produk as harga_asli', 'produks.diskon')
            ->where('penjualan_id', $transaksi->id)->get();

        return view('transaksi.invoice', [
            'penjualan' => $transaksi,
            'pelanggan' => $pelanggan, 
            'user' => $user, 
            'detilPenjualan' => $detilPenjualan
            ]);
        }
        public function destroy (Request $request, Penjualan $transaksi)
    {
            $transaksi->update([
                'status'=>'batal'
        ]);

        return back()->with('destroy', 'success');
    }
        public function produk (Request $request)
    {

        $search= $request->search;
        $produks = Produk::select('id', 'kode_produk', 'nama_produk')
            ->when ($search, function ($q, $search) {
                return $q->where('nama_produk', 'like', "%{$search}%");
        }) 
        ->orderBy('nama_produk')
        ->take(15)
        ->get();

    return response()->json($produks);
    }

   public function pelanggan (Request $request)
{
    $search = $request->search;
    $pelanggans = Pelanggan::select('id', 'nama')
        ->when($search, function ($q, $search) {
            return $q->where('nama', 'like', "%{$search}%");
        })
        ->orderBy('nama')
        ->take(15)
        ->get();

    // Tambahkan informasi apakah ada hasil pencarian atau tidak
    $response = [
        'data' => $pelanggans,
        'found' => $pelanggans->count() > 0,
        'search_term' => $search
    ];

    return response()->json($response);
}

public function storePelanggan(Request $request)
    {
        try {
            $request->validate([
                'nama' => ['required', 'max:100'],
                'alamat' => ['nullable', 'max:500'],
                'nomor_tlp' => ['nullable', 'max:14']
            ]);

            $pelanggan = Pelanggan::create([
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'nomor_tlp' => $request->nomor_tlp,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pelanggan berhasil ditambahkan',
                'data' => $pelanggan
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi error',
                'errors' => $e->errors()
            ], 422);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

public function cariProduk(Request $request)
{
    $search = $request->get('search');

    $produk = \App\Models\Produk::where('nama_produk', 'like', "%{$search}%")
        ->orWhere('kode_produk', 'like', "%{$search}%")
        ->get();

    return response()->json($produk);
}

    public function addPelanggan(Request $request)
{
    $request->validate([
        'id' => ['required', 'exists:pelanggans,id'] // pakai koma, bukan titik
    ]);

    $pelanggan = Pelanggan::find($request->id);

    $cart = Cart::name($request->user()->id);

    $cart->setExtraInfo([
        'pelanggan' => [
            'id' => $pelanggan->id,
            'nama' => $pelanggan->nama,
        ]
    ]);

    return response()->json(['message' => 'Berhasil.']);
}

    
    public function cetak($id)
{
    $penjualan = Penjualan::with(['pelanggan', 'kasir'])->findOrFail($id);

    $detilPenjualan = DetilPenjualan::join('produks', 'produks.id', 'detil_penjualans.produk_id')
        ->select('detil_penjualans.*', 'produks.nama_produk', 'produks.harga_produk as harga_asli', 'produks.diskon')
        ->where('penjualan_id', $penjualan->id)
        ->get();

    return view('transaksi.cetak', [
        'penjualan' => $penjualan,
        'detilPenjualan' => $detilPenjualan
    ]);
}
    }