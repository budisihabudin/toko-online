@extends('backend.layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')

<div class="py-3 py-lg-4">
    <div class="row">
        <div class="col-lg-6">
            <h4 class="page-title mb-0">Keranjang Belanja</h4>
        </div>
        <div class="col-lg-6">
            <div class="d-none d-lg-block">
                <ol class="breadcrumb m-0 float-end">
                    <li class="breadcrumb-item"><a href="#">Belanja</a></li>
                    <li class="breadcrumb-item active">Keranjang</li>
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
                    <h4 class="card-title mb-0">Data Keranjang</h4>
                </div>

                @if(count($keranjang) > 0)
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                                <th width="100px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($keranjang as $index => $item)
                            <tr>
                                <td>{{ $item['nama_barang'] }}</td>
                                <td>{{ $item['jumlah'] }}</td>
                                <td>Rp {{ number_format($item['harga'],0,',','.') }}</td>
                                <td>Rp {{ number_format($item['subtotal'],0,',','.') }}</td>
                                <td>
                                    <form action="{{ route('keranjang.hapus', $index) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus item ini dari keranjang?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <a href="{{ route('checkout.form') }}" class="btn btn-primary">Checkout</a>
                </div>
                @else
                <p class="text-center text-muted">Keranjang kosong.</p>
                @endif

            </div>
        </div>

    </div>
</div>

@endsection
