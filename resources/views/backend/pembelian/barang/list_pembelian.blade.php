@extends('backend.layouts.app')

@section('title', 'Daftar Pembelian Barang')

@section('content')

<div class="py-3 py-lg-4">
    <div class="row">
        <div class="col-lg-6">
            <h4 class="page-title mb-0">Daftar Pembelian Barang</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title">Data Pembelian</h4>
                </div>

                {{-- Form Pencarian --}}
                <form method="GET" action="{{ route('pembelian.index') }}" class="mb-3">
                    <div class="input-group" style="max-width: 350px;">
                        <input type="text" name="keyword" class="form-control"
                               value="{{ $keyword ?? '' }}"
                               placeholder="Cari penerima / barang..">
                        <button class="btn btn-primary" type="submit">Cari</button>
                    </div>
                </form>

                {{-- FORM UNTUK MULTIPLE KONFIRMASI --}}
                <form action="{{ route('pembelian.multiKonfirmasi') }}" method="POST">
                    @csrf

                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th width="40px">
                                        <input type="checkbox" id="checkAll">
                                    </th>
                                    <th>Penerima</th>
                                    <th>Nama Barang</th>
                                    <th>Jumlah</th>
                                    <th>Total Harga</th>
                                    <th>Tanggal Beli</th>
                                    <th>Status Konfirmasi</th>
                                    <th>Status Bayar</th>
                                    <th>Jenis Pembayaran</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($pembelians as $pembelian)
                                <tr>
                                    <td>
                                        @if($pembelian->status_konfirmasi == 'pending')
                                            <input type="checkbox" 
                                                name="pembelian_ids[]" 
                                                value="{{ $pembelian->id_pembelian }}">
                                        @endif
                                    </td>

                                    <td>{{ $pembelian->nama_penerima }}</td>
                                    <td>{{ $pembelian->barang->nama_barang ?? '-' }}</td>
                                    <td>{{ $pembelian->jumlah }}</td>
                                    <td>Rp {{ number_format($pembelian->harga_total,0,',','.') }}</td>
                                    <td>{{ $pembelian->tanggal_beli }}</td>
                                    <td>{{ $pembelian->status_konfirmasi }}</td>
                                    <td>{{ $pembelian->status_bayar }}</td>
                                    <td>{{ strtoupper($pembelian->jenis_pembayaran) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted">Belum ada data pembelian.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Tombol multiple konfirmasi --}}
                    <button type="submit" 
                            class="btn btn-primary mt-3"
                            onclick="return confirm('Konfirmasi semua pembelian yang dipilih?')">
                        Konfirmasi Multiple
                    </button>
                </form>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $pembelians->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>
    </div>
</div>

{{-- Script Select All --}}
<script>
document.getElementById('checkAll').addEventListener('click', function() {
    let checkboxes = document.querySelectorAll('input[name="pembelian_ids[]"]');
    checkboxes.forEach(cb => cb.checked = this.checked);
});
</script>

@endsection
