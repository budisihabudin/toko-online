@extends('backend.layouts.app')

@section('title', 'Tambah Kategori Barang')

@section('content')

<div class="py-3 py-lg-4">
    <div class="row">
        <div class="col-lg-6">
            <h4 class="page-title mb-0">Tambah Kategori Barang</h4>
        </div>
        <div class="col-lg-6">
            <div class="d-none d-lg-block">
                <ol class="breadcrumb m-0 float-end">
                    <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('kategoribarang.index') }}">List Kategori</a></li>
                    <li class="breadcrumb-item active">Tambah Kategori</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Form Tambah Kategori</h4>
                <p class="card-subtitle mb-4 font-size-13">Silakan isi nama kategori dengan benar.</p>

                <form action="{{ route('kategoribarang.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text"
                               name="kategori_barang"
                               class="form-control"
                               placeholder="Masukkan nama kategori"
                               value="{{ old('kategori_barang') }}"
                               required>

                        @error('kategori_barang')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('kategoribarang.index') }}" class="btn btn-secondary">Batal</a>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection
