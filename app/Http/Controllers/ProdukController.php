<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
   
   public function index(Request $request)
{
    $query = Produk::query()
        ->join('kategoris', 'produks.kategori_id', '=', 'kategoris.id')
        ->select('produks.*', 'kategoris.nama_kategori');

    if ($request->has('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('kode_produk', 'like', "%$search%")
              ->orWhere('nama_produk', 'like', "%$search%");
        });
    }

    $produks = $query->paginate(10);
    return view('produk.index', compact('produks'));
}

    public function create()
    {
        $dataKategori = Kategori::orderBy('nama_kategori')->get();

        $kategoris = [
            ['', 'Pilih Kategori:']
        ];

        foreach ($dataKategori as $kategori) {
            $kategoris[] = [$kategori->id, $kategori->nama_kategori];
        }

        return view('produk.create', [
            'kategoris' => $kategoris
        ]);
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'kode_produk' => ['required', 'max:250', 'unique:produks'],
            'nama_produk' => ['required', 'max:150'],
            'harga_modal' => ['required', 'numeric'],
            'persen_keuntungan' => ['required', 'numeric', 'min:0'],
            'diskon' => ['required', 'numeric', 'between:0,100'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ]);

        $harga_modal = $request->harga_modal;
        $persen_keuntungan = $request->persen_keuntungan;
        $diskon = $request->diskon;

        // Hitung keuntungan
        $keuntungan = $harga_modal * ($persen_keuntungan / 100);
        $harga_dengan_untung = $harga_modal + $keuntungan;
        
        // Hitung harga setelah diskon
        $potongan_diskon = $harga_dengan_untung * ($diskon / 100);
        $harga_final = $harga_dengan_untung - $potongan_diskon;

        Produk::create([
            'kode_produk' => $request->kode_produk,
            'nama_produk' => $request->nama_produk,
            'harga_produk' => $harga_modal,
            'persen_keuntungan' => $persen_keuntungan,
            'diskon' => $diskon,
            'harga' => $harga_final,
            'kategori_id' => $request->kategori_id,
        ]);


        return redirect()->route('produk.index')->with('store', 'success');
    }

    
    public function show(Produk $produk)
    {
        abort(404);
    }

    
    public function edit(Produk $produk)
    {
        $dataKategori = Kategori::orderBy('nama_kategori')->get();

        $kategoris = [
            ['', 'Pilih Kategori:']
        ];

        foreach ($dataKategori as $kategori) {
            $kategoris[] = [$kategori->id, $kategori->nama_kategori];
        }

        return view('produk.edit', [
            'produk' => $produk,
            'kategoris' => $kategoris,
        ]);
    }

   
    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'kode_produk' => ['required', 'max:250', 'unique:produks,kode_produk,' . $produk->id],
            'nama_produk' => ['required', 'max:150'],
            'harga_modal' => ['required', 'numeric'],
            'persen_keuntungan' => ['required', 'numeric', 'min:0'],
            'diskon' => ['required', 'numeric', 'between:0,100'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ]);

        $harga_modal = $request->harga_modal;
        $persen_keuntungan = $request->persen_keuntungan;
        $diskon = $request->diskon;

        // Hitung keuntungan
        $keuntungan = $harga_modal * ($persen_keuntungan / 100);
        $harga_dengan_untung = $harga_modal + $keuntungan;
        
        // Hitung harga setelah diskon
        $potongan_diskon = $harga_dengan_untung * ($diskon / 100);
        $harga_final = $harga_dengan_untung - $potongan_diskon;

        $produk->update($request->all());

        return redirect()->route('produk.index')->with('update', 'success');
    }

    
    public function destroy(Produk $produk)
    {
        $produk->delete();

        return back()->with('destroy', 'succes');
    }

    public function search(Request $request)
{
    $keyword = $request->keyword;
    $produk = Produk::where('nama', 'like', "%$keyword%")->get();

    return view('produk.hasil', compact('produk', 'keyword'));
}

}