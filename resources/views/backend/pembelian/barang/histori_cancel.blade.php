@extends('backend.layouts.app')

@section('title', 'Histori Pembelian Cancel')

@section('content')

<div class="py-3 py-lg-4">
    <div class="row">
        <div class="col-lg-6">
            <h4 class="page-title mb-0">Histori Pembelian Cancel</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title">Data Histori Cancel</h4>
                </div>

                {{-- Form Pencarian --}}
                <form method="GET" action="{{ route('pembelian.historiCancel') }}" class="mb-3">
                    <div class="input-group" style="max-width: 350px;">
                        <input type="text" name="keyword" class="form-control"
                            placeholder="Cari penerima / barang..."
                            value="{{ $keyword ?? '' }}">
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
                                @forelse($pembelians as $p)
                                <tr>
                                    {{-- Checkbox hanya muncul jika status cancel --}}
                                    <td>
                                        @if($p->status_konfirmasi == 'cancel')
                                            <input type="checkbox" 
                                                name="pembelian_ids[]" 
                                                value="{{ $p->id_pembelian }}">
                                        @endif
                                    </td>

                                    <td>{{ $p->nama_penerima }}</td>
                                    <td>{{ $p->alamat_pengiriman }}</td>
                                    <td>{{ $p->barang->nama_barang ?? '-' }}</td>
                                    <td>{{ $p->jumlah }}</td>
                                    <td>Rp {{ number_format($p->harga_total ?? $p->total_harga,0,',','.') }}</td>
                                    <td>{{ $p->status_bayar }}</td>
                                    <td class="text-danger fw-bold">{{ $p->status_konfirmasi }}</td>
                                    <td>{{ $p->tanggal_beli ?? $p->created_at }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">Tidak ada data histori cancel.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Tombol multiple konfirmasi --}}
                    <button type="submit" 
                            class="btn btn-primary mt-3"
                            onclick="return confirm('Konfirmasi semua pembelian cancel yang dipilih?')">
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
