<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - BPH MIGAS</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }

        /* Navbar style */
        .navbar-custom {
            background-color: #003366;
        }

        .navbar-custom .navbar-brand,
        .navbar-custom .nav-link {
            color: #fff !important;
        }

        /* Horizontal scroll cards */
        .scroll-container {
            overflow-x: auto;
            white-space: nowrap;
            padding-bottom: 10px;
        }

        .scroll-item {
            display: inline-block;
            width: 300px;
            margin-right: 15px;
            vertical-align: top;
        }

        .card {
            border-radius: 10px;
            overflow: hidden;
        }

        footer {
            background-color: #003366;
            color: #fff;
            padding: 15px 0;
            text-align: center;
            margin-top: 30px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            BPH MIGAS
        </a>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link fw-bold" href="{{ route('register') }}">Register</a>
            </li>
        </ul>
    </div>
</nav>

<!-- CONTENT -->
<div class="container mt-4" style="margin-bottom: 80px;">

    <h3 class="mb-3">Daftar Barang</h3>

    <div class="scroll-container">

        @forelse($barangs as $barang)
            <div class="scroll-item">
                <div class="card h-100">

                    @if($barang->foto_barang)
                        <img src="{{ asset('storage/barang/'.$barang->foto_barang) }}"
                             class="card-img-top"
                             style="height: 200px; object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/300x200?text=No+Image"
                             class="card-img-top"
                             style="height: 200px; object-fit: cover;">
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $barang->nama_barang }}</h5>
                        <p class="card-text mb-1"><strong>Stok:</strong> {{ $barang->stok_barang }}</p>
                        <p class="card-text mb-1"><strong>Harga:</strong> Rp {{ number_format($barang->harga_barang, 0, ',', '.') }}</p>
                        <p class="card-text mb-2"><strong>Kategori:</strong> {{ $barang->kategori->kategori_barang }}</p>

                        <form action="{{ route('keranjang.tambah', $barang->id_barang) }}" method="POST">
                            @csrf
                            <input type="number" name="jumlah" value="1" min="1" class="form-control mb-2">

                            <button type="submit" class="btn btn-success w-100">
                                Tambah ke Keranjang
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        @empty
            <div class="text-center text-muted">
                Belum ada barang untuk ditampilkan.
            </div>
        @endforelse

    </div>

</div>

<!-- FOOTER -->
<footer>
    <div class="container">
        <span class="fw-bold">© {{ date('Y') }} BPH MIGAS</span>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
