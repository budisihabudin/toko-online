@extends('backend.layouts.app')

@section('title', 'List Akun')

@section('content')

<div class="py-3 py-lg-4">
    <div class="row">
        <div class="col-lg-6">
            <h4 class="page-title mb-0">List Akun</h4>
        </div>
        <div class="col-lg-6">
            <div class="d-none d-lg-block">
                <ol class="breadcrumb m-0 float-end">
                    <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                    <li class="breadcrumb-item active">List Akun</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <!-- Form Pencarian + Tombol Tambah -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <form action="{{ route('admin.index') }}" method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control me-2" placeholder="Cari username / role.." value="{{ request('search') }}" style="max-width: 350px;">
                        <button type="submit" class="btn btn-primary">Cari</button>
                    </form>

                    <a href="{{ route('admin.createakun') }}" class="btn btn-primary">
                        Tambah Akun
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th width="180px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($akuns as $index => $r)
                            <tr>
                                <td>{{ $akuns->firstItem() + $index }}</td>
                                <td>{{ $r->username }}</td>
                                <td>{{ $r->role }}</td>
                                <td>
                                    <a href="{{ route('admin.editakun', $r->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('admin.destroyakun', $r->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Tidak ada data akun.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $akuns->links() }}
                </div>

            </div>
        </div>
    </div>
</div>

@endsection
