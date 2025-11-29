@extends('backend.layouts.app')

@section('title', 'Histori Pembelian')

@section('content')
<div class="py-3 py-lg-4">
    <div class="row">
        <div class="col-lg-6">
            <h4 class="page-title mb-0">Histori Pembelian</h4>
        </div>
        <div class="col-lg-6">
            <div class="d-none d-lg-block">
                <ol class="breadcrumb m-0 float-end">
                    <li class="breadcrumb-item"><a href="#">Belanja</a></li>
                    <li class="breadcrumb-item active">Histori Pembelian</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <!-- Form Pencarian -->
                <form action="{{ route('pelanggan.histori') }}" method="GET" class="d-flex mb-3">
                    <input type="text" name="search" class="form-control me-2" placeholder="Cari nama barang.." value="{{ request('search') }}" style="max-width: 350px;">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </form>


                @if($pembelian->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Total Harga</th>
                                <th>Tanggal Beli</th>
                                <th>Status Pengiriman</th>
                                <th>Jenis Pengiriman</th>
                                <th>Tanggal Diterima</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pembelian as $key => $item)
                            <tr>
                                <td>{{ $pembelian->firstItem() + $key }}</td>
                                <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                                <td>{{ $item->jumlah }}</td>
                                <td>Rp {{ number_format($item->harga_total,0,',','.') }}</td>
                                <td>{{ $item->tanggal_beli }}</td>
                                <td>{{ $item->status_pengiriman }}</td>
                                <td>{{ $item->jenis_pengiriman }}</td>
                                <td>{{ $item->tanggal_diterima ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $pembelian->links() }}
                </div>

                @else
                    <p class="text-center text-muted">Belum ada histori pembelian.</p>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection
