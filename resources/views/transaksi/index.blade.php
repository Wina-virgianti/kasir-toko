@extends('layouts.main', ['title' => 'Transaksi'])

@section('title-content')
    <i class="fas fa-cash-register mr-2"></i>
    Transaksi
@endsection

@section('content')
    @if (session('store') == 'success')
        <x-alert type="success">
            <strong>Berhasil dibuat!</strong> Transaksi berhasil dibuat.
        </x-alert>
    @endif

    <div class="card card-orange card-outline">
        <div class="card-header form-inline">
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i> Buat Transaksi Baru
            </a>
            <form action="?" method="get" class="ml-auto">
                <div class="input-group">
                    <input type="text" class="form-control" name="search" value="{{ request()->search }}"
                        placeholder="Nomor Transaksi">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body p-0">
      <table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>#</th>
            <th>Nomor Transaksi</th>
            <th>Pelanggan</th>
            <th>Kasir</th>
            <th>Total</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th></th> {{-- Kolom tombol invoice --}}
        </tr>
    </thead>
    <tbody>
        @foreach($penjualans as $key => $item)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $item->nomor_transaksi }}</td>
            <td>{{ $item->nama_pelanggan }}</td>
            <td>{{ $item->nama_kasir }}</td>
            <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td>
            <td class="text-center">
                @if($item->status === 'batal')
                    <span style="color:red;">&#10008;</span> {{-- ❌ --}}
                @else
                    <span style="color:green;">&#10004;</span> {{-- ✔ --}}
                @endif
            </td>
            <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('Y-m-d H:i:s') }}</td>
            <td>
                <a href="{{ route('transaksi.show', ['transaksi' => $item->id]) }}" class="btn btn-success btn-sm">
                    Invoice
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</div>

<div class="card-footer">
    {{ $penjualans->links('vendor.pagination.bootstrap-4') }}
</div>
</div>
@endsection
