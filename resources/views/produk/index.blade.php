@extends('layouts.main', ['title' => 'Produk'])
@section('title-content')
  <i class="fas fa-box-open mr-2"></i>
  Produk
@endsection
@section('content')

@if (session('store') == 'success')
  <x-alert type="success">
    <strong>Berhasil dibuat!</strong> Produk berhasil dibuat.
  </x-alert>
@endif

@if (session('update') == 'success')
  <x-alert type="success">
    <strong>Berhasil diupdate!</strong> Produk berhasil diupdate.
  </x-alert>
@endif

@if (session('destroy') == 'success')
  <x-alert type="success">
    <strong>Berhasil dihapus!</strong> Produk berhasil dihapus.
  </x-alert>
@endif

<div class="card card-orange card-outline">
  <div class="card-header form-inline">
    <a href="{{ route('produk.create') }}" class="btn btn-primary">
      <i class="fas fa-plus mr-2"></i> Tambah
    </a>

    <!-- FORM PENCARIAN -->
    <form action="{{ route('produk.index') }}" method="GET" class="ml-auto">
  <div class="input-group">
    <x-input 
      name="search" 
      type="text" 
      class="form-control" 
      value="{{ request()->search }}" 
      placeholder="Kode, Nama Produk" />
    <div class="input-group-append">
      <button type="submit" class="btn btn-primary">
        <i class="fas fa-search"></i>
      </button>
    </div>
  </div>
</form>
    <!-- END FORM -->
  </div>

  <div class="card-body p-0">
    <table class="table table-bordered table-hover">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Kode</th>
          <th>Nama Produk</th>
          <th>Kategori</th>
          <th>Harga Modal</th>
          <th>Keuntungan</th>
          <th>Diskon</th>
          <th>Harga Jual</th>
          <th>Stok</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($produks as $key => $produk)
        <tr>
          <td>{{ $produks->firstItem() + $key }}</td>
          <td>{{ $produk->kode_produk }}</td>
          <td>{{ $produk->nama_produk }}</td>
          <td>{{ $produk->nama_kategori }}</td>
          <td class="text-right">Rp {{ number_format($produk->harga_produk, 0, ',', '.') }}</td>
          <td class="text-center">
            <span class="badge badge-info">
              {{ number_format($produk->persen_keuntungan, 1) }}%
            </span>
          </td>
          <td class="text-center">
            <span class="badge badge-warning">
              {{ $produk->diskon }}%
            </span>
          </td>
          <td class="text-right">
            @php
                $hargaAsli = $produk->harga_produk + ($produk->harga_produk * $produk->persen_keuntungan/100);
            @endphp
            @if($produk->diskon > 0)
              <div style="color: red; text-decoration: line-through; font-size: 0.9em;">
                Rp {{ number_format($hargaAsli, 0, ',', '.') }}
              </div>
            @endif
            <div style="color: green; font-weight: bold;">
              Rp {{ number_format($produk->harga, 0, ',', '.') }}
            </div>
            @if($produk->diskon > 0)
              <div style="font-size: 0.8em; color: #666;">
                Hemat: Rp {{ number_format($hargaAsli - $produk->harga, 0, ',', '.') }}
              </div>
            @endif
          </td>
          <td>{{ $produk->stok }}</td>
          <td class="text-start align-middle">
            <a href="{{ route('produk.edit', ['produk' => $produk->id]) }}"
               class="btn btn-xs text-success p-0 mr-1">
              <i class="fas fa-edit"></i>
            </a>

            <button type="button" data-toggle="modal" data-target="#modalDelete"
                    data-url="{{ route('produk.destroy', ['produk' => $produk->id]) }}"
                    class="btn btn-xs text-danger p-0 btn-delete">
              <i class="fas fa-trash"></i>
            </button>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="card-footer">
    {{ $produks->links('vendor.pagination.bootstrap-4') }}
  </div>
</div>

@endsection

@push('modals')
  <x-modal-delete />
@endpush
