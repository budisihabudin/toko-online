@extends('backend.layouts.app')

@section('title', 'Histori Konfirmasi Pembelian')

@section('content')

<div class="py-3 py-lg-4">
    <div class="row">
        <div class="col-lg-6">
            <h4 class="page-title mb-0">Histori Konfirmasi Pembelian</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title">Data Histori Konfirmasi</h4>
                </div>

                {{-- Form Pencarian --}}
                <form method="GET" action="{{ route('pembelian.histori') }}" class="mb-3">
                    <div class="input-group" style="max-width: 350px;">
                        <input type="text" name="keyword" class="form-control"
                            placeholder="Cari penerima / barang..."
                            value="{{ $keyword }}">
                        <button class="btn btn-primary" type="submit">Cari</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Penerima</th>
                                <th>Alamat</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Total Harga</th>
                                <th>Status Bayar</th>
                                <th>Status Konfirmasi</th>
                                <th>Tanggal Beli</th>
                            </tr>
                        </thead>

                        <tbody>
                        @forelse ($pembelians as $p)
                            <tr>
                                <td>{{ ($pembelians->currentPage()-1) * $pembelians->perPage() + $loop->iteration }}</td>

                                <td>{{ $p->nama_penerima }}</td>
                                <td>{{ $p->alamat_pengiriman }}</td>

                                <td>{{ $p->barang->nama_barang ?? '-' }}</td>

                                <td>{{ $p->jumlah }}</td>

                                <td>Rp {{ number_format($p->harga_total ?? $p->total_harga) }}</td>

                                <td>{{ $p->status_bayar }}</td>

                                <td class="text-success fw-bold">{{ $p->status_konfirmasi }}</td>

                                <td>{{ $p->tanggal_beli ?? $p->created_at }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">Tidak ada data histori konfirmasi.</td>
                            </tr>
                        @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $pembelians->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
