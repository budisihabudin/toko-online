@extends('backend.layouts.app')

@section('title', 'Checkout')

@section('content')

<div class="py-3 py-lg-4">
    <div class="row">
        <div class="col-lg-6">
            <h4 class="page-title mb-0">Form Checkout</h4>
        </div>
        <div class="col-lg-6">
            <div class="d-none d-lg-block">
                <ol class="breadcrumb m-0 float-end">
                    <li class="breadcrumb-item"><a href="#">Belanja</a></li>
                    <li class="breadcrumb-item active">Checkout</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-body">

                @if(count($keranjang) > 0)
                <form action="{{ route('checkout.simpan') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="nama_penerima" class="form-label">Nama Penerima</label>
                        <input type="text" name="nama_penerima" id="nama_penerima" class="form-control" required
                               placeholder="Masukkan nama penerima">
                    </div>

                    <div class="mb-3">
                        <label for="telepon_penerima" class="form-label">Telepon Penerima</label>
                        <input type="text" name="telepon_penerima" id="telepon_penerima" class="form-control" required
                               placeholder="Masukkan nomor telepon penerima">
                    </div>

                    <div class="mb-3">
                        <label for="alamat_pengiriman" class="form-label">Alamat Pengiriman</label>
                        <input type="text" name="alamat_pengiriman" id="alamat_pengiriman" class="form-control" required
                               placeholder="Masukkan alamat lengkap pengiriman">
                    </div>

                    <div class="mb-3">
                        <label for="jenis_pembayaran" class="form-label">Jenis Pembayaran</label>
                        <select name="jenis_pembayaran" id="jenis_pembayaran" class="form-select" required>
                            <option value="">-- Pilih Jenis Pembayaran --</option>
                            <option value="cod">Cash COD</option>
                            <option value="transfer">Transfer</option>
                        </select>
                    </div>

                    <div class="mb-3" id="div_bukti_bayar">
                        <label for="bukti_bayar" class="form-label">Upload Bukti Bayar</label>
                        <input type="file" name="bukti_bayar" id="bukti_bayar" class="form-control">
                        <small class="text-muted">Hanya diisi jika pilih Transfer</small>
                    </div>

                    <h5>Daftar Barang:</h5>
                    <ul class="list-group mb-3">
                        @foreach($keranjang as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $item['nama_barang'] }} ({{ $item['jumlah'] }} x Rp {{ number_format($item['harga'],0,',','.') }})
                                <span>Rp {{ number_format($item['subtotal'],0,',','.') }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <button type="submit" class="btn btn-primary">Konfirmasi Pembelian</button>
                </form>
                @else
                <p class="text-center text-muted">Keranjang kosong.</p>
                @endif

            </div>
        </div>

    </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const jenisPembayaran = document.getElementById('jenis_pembayaran');
    const divBuktiBayar = document.getElementById('div_bukti_bayar');
    const inputBuktiBayar = document.getElementById('bukti_bayar');

    function toggleBuktiBayar() {
        if(jenisPembayaran.value === 'transfer') {
            divBuktiBayar.style.display = 'block';
            inputBuktiBayar.required = true;
        } else {
            divBuktiBayar.style.display = 'none';
            inputBuktiBayar.required = false;
            inputBuktiBayar.value = '';
        }
    }

    jenisPembayaran.addEventListener('change', toggleBuktiBayar);

    toggleBuktiBayar(); // jalankan sekali saat load
});
</script>
@endsection
