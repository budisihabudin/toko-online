@extends('backend.layouts.app')

@section('title', 'Tambah Barang')

@section('content')

<div class="py-3 py-lg-4">
    <div class="row">
        <div class="col-lg-6">
            <h4 class="page-title mb-0">Tambah Barang</h4>
        </div>
        <div class="col-lg-6">
            <div class="d-none d-lg-block">
                <ol class="breadcrumb m-0 float-end">
                    <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('barang.index') }}">List Barang</a></li>
                    <li class="breadcrumb-item active">Tambah Barang</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Form Tambah Barang</h4>
                <p class="card-subtitle mb-4 font-size-13">
                    Silakan isi data barang dengan benar.
                </p>

                <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Foto Barang (opsional) --}}
                    <div class="mb-3">
                        <label class="form-label">Foto Barang</label>
                        <input type="file" name="foto_barang" class="form-control" placeholder="Pilih file foto (opsional)">
                        @error('foto_barang')<div class="text-danger">{{ $message }}</div>@enderror
                    </div>

                    {{-- Nama Barang --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" 
                               value="{{ old('nama_barang') }}" 
                               placeholder="Masukkan nama barang" required>
                        @error('nama_barang')<div class="text-danger">{{ $message }}</div>@enderror
                    </div>

                    {{-- Stok Barang --}}
                    <div class="mb-3">
                        <label class="form-label">Stok Barang</label>
                        <input type="number" name="stok_barang" class="form-control" 
                               value="{{ old('stok_barang') }}" 
                               placeholder="Masukkan jumlah stok" required>
                        @error('stok_barang')<div class="text-danger">{{ $message }}</div>@enderror
                    </div>

                    {{-- Harga Barang --}}
                    <div class="mb-3">
                        <label class="form-label">Harga Barang</label>
                        <input type="number" name="harga_barang" class="form-control" 
                               value="{{ old('harga_barang') }}" 
                               placeholder="Masukkan harga barang" required>
                        @error('harga_barang')<div class="text-danger">{{ $message }}</div>@enderror
                    </div>

                    {{-- Kategori Barang --}}
                    <div class="mb-3">
                        <label class="form-label">Kategori Barang</label>
                        <select name="id_kategori_barang" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id_kategori_barang }}" 
                                    {{ old('id_kategori_barang')==$kategori->id_kategori_barang?'selected':'' }}>
                                    {{ $kategori->kategori_barang }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_kategori_barang')<div class="text-danger">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>
                </form>

            </div>
        </div>
    </div>
</div>

@endsection
