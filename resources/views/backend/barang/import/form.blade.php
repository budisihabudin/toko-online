@extends('backend.layouts.app')

@section('title', 'Import Barang')

@section('content')
<div class="py-3 py-lg-4">
    <div class="row">
        <div class="col-lg-12">
            <h4 class="page-title mb-3">Import Barang</h4>

            <div class="mb-3">
                <a href="{{ route('import.download') }}" class="btn btn-info">
                    Download Excel Import Barang
                </a>

                <a href="{{ route('import.downloadKategori') }}" class="btn btn-warning">
                    Download Excel Kategori Barang
                </a>
            </div>

            <form action="{{ route('import.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="file" class="form-label">Pilih file CSV</label>
                    <input type="file" name="file" id="file" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success">Import</button>
                <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
