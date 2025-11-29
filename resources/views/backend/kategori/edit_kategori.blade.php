@extends('backend.layouts.app')

@section('title', 'Edit Kategori Barang')

@section('content')

<div class="py-3 py-lg-4">
    <div class="row">
        <div class="col-lg-6">
            <h4 class="page-title mb-0">Edit Kategori Barang</h4>
        </div>
        <div class="col-lg-6">
            <div class="d-none d-lg-block">
                <ol class="breadcrumb m-0 float-end">
                    <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('kategoribarang.index') }}">List Kategori</a></li>
                    <li class="breadcrumb-item active">Edit Kategori</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Form Edit Kategori</h4>
                <p class="card-subtitle mb-4 font-size-13">Silakan perbarui nama kategori dengan benar.</p>

                <form action="{{ route('kategoribarang.update', $kategori->id_kategori_barang) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text"
                               name="kategori_barang"
                               class="form-control"
                               value="{{ old('kategori_barang', $kategori->kategori_barang) }}"
                               placeholder="Masukkan nama kategori"
                               required>

                        @error('kategori_barang')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('kategoribarang.index') }}" class="btn btn-secondary">Kembali</a>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection
