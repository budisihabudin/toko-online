@extends('backend.layouts.app')

@section('title', 'Histori Pengiriman')

@section('content')

<div class="py-3 py-lg-4">
    <div class="row">
        <div class="col-lg-6">
            <h4 class="page-title mb-0">Histori Pengiriman</h4>
        </div>
        <div class="col-lg-6">
            <div class="d-none d-lg-block">
                <ol class="breadcrumb m-0 float-end">
                    <li class="breadcrumb-item"><a href="#">Pengiriman</a></li>
                    <li class="breadcrumb-item active">Histori Pengiriman</li>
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
                    <form action="{{ route('pengiriman.histori') }}" method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control me-2" placeholder="Cari penerima / barang.." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary">Cari</button>
                    </form>
                </div>

                <form action="{{ route('pengiriman.konfirmasiMultiDiterima') }}" method="POST">
                    @csrf

                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="checkAll"></th>
                                    <th>No</th>
                                    <th>Barang</th>
                                    <th>Penerima</th>
                                    <th>Telepon</th>
                                    <th>Alamat</th>
                                    <th>Tanggal Pengiriman</th>
                                    <th>Tanggal Diterima</th>
                                    <th>Status Pengiriman</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pembelians as $index => $p)
                                <tr>
                                    <td>
                                        @if($p->status_pengiriman != 'diterima')
                                            <input type="checkbox" name="pembelian_ids[]" value="{{ $p->id_pembelian }}">
                                        @endif
                                    </td>
                                    <td>{{ $pembelians->firstItem() + $index }}</td>
                                    <td>{{ $p->barang->nama_barang ?? '-' }}</td>
                                    <td>{{ $p->nama_penerima }}</td>
                                    <td>{{ $p->telepon_penerima }}</td>
                                    <td>{{ $p->alamat_pengiriman }}</td>
                                    <td>{{ $p->tanggal_pengiriman }}</td>
                                    <td>{{ $p->tanggal_diterima ?? '-' }}</td>
                                    <td>
                                        @if($p->status_pengiriman == 'pending')
                                            <span class="badge bg-secondary">Pending</span>
                                        @elseif($p->status_pengiriman == 'dikirim')
                                            <span class="badge bg-warning">Dikirim</span>
                                        @elseif($p->status_pengiriman == 'diterima')
                                            <span class="badge bg-success">Diterima</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">Tidak ada histori pengiriman.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <button type="submit" class="btn btn-success mt-3">Konfirmasi Diterima (Multi)</button>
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
