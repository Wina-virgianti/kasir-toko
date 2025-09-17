<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Faktur Pembayaran</title>
  <style>
    body {
      font-family: Arial, Helvetica, sans-serif;
      font-size: 12px;
      margin: 0;
      padding: 20px;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .invoice {
      width: 70mm;
      border: 1px solid #ddd;
      padding: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    table {
      width: 100%;
    }

    .center {
      text-align: center;
    }

    .right {
      text-align: right;
    }

    hr {
      border-top: 1px solid #8c8b8b;
    }

    .strike {
      text-decoration: line-through;
      font-size: 10px;
    }

    .discount-badge {
      background-color: #dc3545;
      color: white;
      padding: 1px 3px;
      border-radius: 2px;
      font-size: 8px;
      margin-left: 5px;
    }

    .product-line {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
    }

    .product-info {
      flex: 1;
    }

    .price-info {
      text-align: right;
    }

    @media print {
      body {
        padding: 0;
        display: block;
        min-height: auto;
      }
      
      .invoice {
        border: none;
        box-shadow: none;
        padding: 0;
        margin: 0 auto;
      }
    }
  </style>
</head>

<body onload="javascript:window.print()">
  <div class="invoice">
    <h3 class="center">{{ config('app.name') }}</h3>
    <p class="center">
      Jl. Raya Padaherang Km.1, Desa Padaherang <br>
      Kec.Padaherang - Kab.Pangandaran
    </p>
    <hr>

    <p>
      Kode Transaksi : {{ $penjualan->nomor_transaksi }} <br>
      Tanggal : {{ date('d/m/Y H:i:s', strtotime($penjualan->tanggal)) }} <br>
      Pelanggan : {{ $penjualan->pelanggan->nama ?? 'Umum' }} <br>
    Kasir : {{ $penjualan->kasir->name ?? 'Administrator' }}

    </p>
    <hr>

    <table>
  @forelse ($detilPenjualan ?? [] as $row)
    <tr>
      <td colspan="2">
        <div class="product-line">
          <div class="product-info">
            {{ $row->jumlah }} {{ $row->nama_produk }}

            @if($row->diskon > 0)
              <br>
              <span class="strike">{{ number_format($row->harga_asli, 0, ',', '.') }}</span>
              x {{ number_format($row->harga_produk, 0, ',', '.') }}
              <span class="discount-badge">-{{ $row->diskon }}%</span>
            @else
              x {{ number_format($row->harga_produk, 0, ',', '.') }}
            @endif
          </div>
        </div>
      </td>
    </tr>
  @empty
    <tr>
      <td colspan="2" style="text-align:center; padding:10px;">
        Tidak ada item dalam transaksi
      </td>
    </tr>
  @endforelse
</table>


    <hr>

    @php
      $totalDiskon = 0;
      foreach($detilPenjualan as $item) {
          if($item->diskon > 0) {
              $totalDiskon += ($item->harga_asli - $item->harga_produk) * $item->jumlah;
          }
      }
    @endphp

    <p class="right">
      Sub Total : {{ number_format($penjualan->subtotal, 0, ',', '.') }} <br>
      @if($totalDiskon > 0)
        Diskon : -{{ number_format($totalDiskon, 0, ',', '.') }} <br>
      @endif
      Pajak PPN(10%) : {{ number_format($penjualan->pajak, 0, ',', '.') }} <br>
      Total : {{ number_format($penjualan->total, 0, ',', '.') }} <br>
      Tunai : {{ number_format($penjualan->tunai, 0, ',', '.') }} <br>
      Kembalian : {{ number_format($penjualan->kembalian, 0, ',', '.') }}
    </p>

    <h3 class="center">Terima Kasih</h3>
  </div>
</body>

</html>