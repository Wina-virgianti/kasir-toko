@extends('layouts.main', ['title' => 'Tambah Pelanggan'])

@section('title-content')
    <i class="fas fa-user-plus mr-2"></i>
    Tambah Pelanggan
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-6"> {{-- Form di sisi kiri --}}
            <div class="card card-orange card-outline">
                <div class="card-header">
                    <strong>Buat Pelanggan Baru</strong>
                </div>

                <div class="card-body">
                    <form action="{{ route('pelanggan.store') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" class="form-control" name="nama" id="nama" required>
                        </div>

                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <textarea class="form-control" name="alamat" id="alamat" required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="nomor_tlp">Nomor Telepon/HP</label>
                            <input type="text" class="form-control" name="nomor_tlp" id="nomor_tlp" required>
                        </div>

                        <div class="form-group d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">
                                Simpan Pelanggan
                            </button>
                            <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
