@extends('backend.layouts.app')

@section('title', 'Daftar Barang')

@section('content')

<div class="py-3 py-lg-4">
    <div class="row">
        <div class="col-lg-6">
            <h4 class="page-title mb-0">Daftar Barang</h4>
        </div>
        <div class="col-lg-6">
            <div class="d-none d-lg-block">
                <ol class="breadcrumb m-0 float-end">
                    <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                    <li class="breadcrumb-item active">Daftar Barang</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <!-- Form Pencarian + Tombol Tambah / Import -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <form action="{{ route('barang.index') }}" method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control me-2" placeholder="Cari nama barang / kategori..." value="{{ request('search') }}" style="max-width: 350px;">
                        <button type="submit" class="btn btn-primary">Cari</button>
                    </form>

                    <div class="d-flex gap-2">
                        <a href="{{ route('barang.create') }}" class="btn btn-primary">Tambah Barang</a>
                        <a href="{{ route('import.index') }}" class="btn btn-success">Import Barang</a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Nama Barang</th>
                                <th>Stok</th>
                                <th>Harga</th>
                                <th>Kategori</th>
                                <th width="180px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($barangs as $index => $barang)
                            <tr>
                                <td>{{ $barangs->firstItem() + $index }}</td>
                                <td>
                                    @if($barang->foto_barang)
                                        <a href="{{ asset('storage/barang/'.$barang->foto_barang) }}" target="_blank">
                                            <img src="{{ asset('storage/barang/'.$barang->foto_barang) }}" alt="Foto Barang" width="50">
                                        </a>
                                    @else
                                        <span class="text-muted">Kosong</span>
                                    @endif
                                </td>
                                <td>{{ $barang->nama_barang }}</td>
                                <td>{{ $barang->stok_barang }}</td>
                                <td>{{ number_format($barang->harga_barang, 0, ',', '.') }}</td>
                                <td>{{ $barang->kategori->kategori_barang ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('barang.edit', $barang->id_barang) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('barang.destroy', $barang->id_barang) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">Belum ada data barang.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $barangs->links() }}
                </div>

            </div>
        </div>
    </div>
</div>

@endsection
