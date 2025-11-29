@extends('backend.layouts.app')

@section('title', 'Daftar Kategori')

@section('content')

<div class="py-3 py-lg-4">
    <div class="row">
        <div class="col-lg-6">
            <h4 class="page-title mb-0">Daftar Kategori</h4>
        </div>
        <div class="col-lg-6">
            <div class="d-none d-lg-block">
                <ol class="breadcrumb m-0 float-end">
                    <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                    <li class="breadcrumb-item active">Daftar Kategori</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-3">

                    <!-- Form Pencarian -->
                    <form action="{{ route('kategoribarang.index') }}" method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control me-2" placeholder="Cari kategori..." value="{{ request('search') }}" style="max-width: 300px;">
                        <button type="submit" class="btn btn-primary">Cari</button>
                    </form>

                    <a href="{{ route('kategoribarang.create') }}" class="btn btn-primary">
                        Tambah Kategori
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kategori</th>
                                <th width="180px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kategoris as $index => $kategori)
                            <tr>
                                <td>{{ $kategoris->firstItem() + $index }}</td>
                                <td>{{ $kategori->kategori_barang }}</td>
                                <td>
                                    <a href="{{ route('kategoribarang.edit', $kategori->id_kategori_barang) }}"
                                       class="btn btn-warning btn-sm">Edit</a>

                                    <form action="{{ route('kategoribarang.destroy', $kategori->id_kategori_barang) }}"
                                          method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Tidak ada data kategori.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $kategoris->links() }}
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
