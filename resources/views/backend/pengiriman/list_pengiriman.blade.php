@extends('backend.layouts.app')

@section('title', 'Pengiriman Barang')

@section('content')

<div class="py-3 py-lg-4">
    <div class="row">
        <div class="col-lg-6">
            <h4 class="page-title mb-0">Daftar Pembelian Siap Dikirim</h4>
        </div>
        <div class="col-lg-6">
            <div class="d-none d-lg-block">
                <ol class="breadcrumb m-0 float-end">
                    <li class="breadcrumb-item"><a href="#">Pengiriman</a></li>
                    <li class="breadcrumb-item active">Daftar Pengiriman</li>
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
                    <form action="{{ route('pengiriman.index') }}" method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control me-2" placeholder="Cari penerima / barang.." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary">Cari</button>
                    </form>
                </div>

                <form action="{{ route('pengiriman.konfirmasiMulti') }}" method="POST">
                    @csrf

                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="checkAll"></th>
                                    <th>No</th>
                                    <th>Barang</th>
                                    <th>Jumlah</th>
                                    <th>Penerima</th>
                                    <th>Telepon</th>
                                    <th>Alamat</th>
                                    <th>Status Bayar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pembelians as $index => $pembelian)
                                <tr>
                                    <td><input type="checkbox" name="pembelian_ids[]" value="{{ $pembelian->id_pembelian }}"></td>
                                    <td>{{ $pembelians->firstItem() + $index }}</td>
                                    <td>{{ $pembelian->barang->nama_barang ?? '-' }}</td>
                                    <td>{{ $pembelian->jumlah }}</td>
                                    <td>{{ $pembelian->nama_penerima }}</td>
                                    <td>{{ $pembelian->telepon_penerima }}</td>
                                    <td>{{ $pembelian->alamat_pengiriman }}</td>
                                    <td>{{ $pembelian->status_bayar }}</td>

                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Tidak ada data pembelian siap dikirim.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <button type="submit" class="btn btn-primary mt-3">Konfirmasi Pengiriman</button>
                </form>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $pembelians->links() }}
                </div>

            </div>
        </div>

    </div>
</div>

<script>
document.getElementById('checkAll').addEventListener('click', function() {
    let checkboxes = document.querySelectorAll('input[name="pembelian_ids[]"]');
    checkboxes.forEach(cb => cb.checked = this.checked);
});
</script>

@endsection
