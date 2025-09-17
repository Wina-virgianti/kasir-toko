@extends('layouts.main', ['title' => 'Edit Pelanggan'])

@section('title-content')
    <i class="fas fa-edit mr-2"></i> Edit Pelanggan
@endsection

@section('content')
    <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" name="nama" id="nama" value="{{ old('nama', $pelanggan->nama) }}" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea name="alamat" id="alamat" class="form-control">{{ old('alamat', $pelanggan->alamat) }}</textarea>
        </div>

        <div class="form-group">
            <label for="nomor_tlp">Nomor Telepon/HP</label>
            <input type="text" name="nomor_tlp" id="nomor_tlp" value="{{ old('nomor_tlp', $pelanggan->nomor_tlp) }}" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
