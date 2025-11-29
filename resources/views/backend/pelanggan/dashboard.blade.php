@extends('backend.layouts.app')

@section('title', 'Dashboard BPH MIGAS')

@section('content')
<div class="py-3 py-lg-4">
    <div class="row align-items-center">
        <div class="col-lg-6">
            <h4 class="page-title mb-0">Dashboard</h4>
        </div>
        <div class="col-lg-6 d-flex justify-content-end align-items-center">
            <ol class="breadcrumb m-0 me-3">
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item active">Home</li>
            </ol>

            <!-- Icon Keranjang -->
            <a href="{{ route('keranjang.lihat') }}" class="btn btn-outline-primary position-relative">
                <i class="fa fa-shopping-cart"></i> Keranjang
                @if(session('keranjang') && count(session('keranjang')) > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ array_sum(array_column(session('keranjang'), 'jumlah')) }}
                    </span>
                @endif
            </a>
        </div>
    </div>
</div>

<div class="row mt-3">
    @forelse($barangs as $barang)
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            @if($barang->foto_barang)
                <img src="{{ asset('storage/barang/'.$barang->foto_barang) }}" class="card-img-top" alt="{{ $barang->nama_barang }}" style="height: 200px; object-fit: cover;">
            @else
                <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" alt="No Image" style="height: 200px; object-fit: cover;">
            @endif
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">{{ $barang->nama_barang }}</h5>
                <p class="card-text mb-1"><strong>Stok:</strong> {{ $barang->stok_barang }}</p>
                <p class="card-text mb-1"><strong>Harga:</strong> Rp {{ number_format($barang->harga_barang, 0, ',', '.') }}</p>
                <p class="card-text mb-2"><strong>Kategori:</strong> {{ $barang->kategori->kategori_barang }}</p>
                
                <!-- Tombol ke keranjang -->
                <form action="{{ route('keranjang.tambah', $barang->id_barang) }}" method="POST">
                    @csrf
                    <input type="number" name="jumlah" value="1" min="1" class="form-control mb-1">
                    <button type="submit" class="btn btn-success btn-block">Tambah ke Keranjang</button>
                </form>

            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center text-muted">
        Belum ada barang untuk ditampilkan.
    </div>
    @endforelse
</div>
@endsection
