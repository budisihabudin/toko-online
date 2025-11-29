@extends('backend.layouts.app')

@section('title', 'Konfirmasi Pengiriman')

@section('content')

<div class="py-3 py-lg-4">
    <div class="row">
        <div class="col-lg-6">
            <h4 class="page-title mb-0">Konfirmasi Pengiriman</h4>
        </div>
        <div class="col-lg-6">
            <div class="d-none d-lg-block">
                <ol class="breadcrumb m-0 float-end">
                    <li class="breadcrumb-item"><a href="#">Pengiriman</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('pengiriman.index') }}">Daftar Pengiriman</a></li>
                    <li class="breadcrumb-item active">Konfirmasi Pengiriman</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Form Konfirmasi Pengiriman</h4>
                <p class="card-subtitle mb-4 font-size-13">Silakan isi tanggal pengiriman dan jenis pengiriman dengan benar.</p>

                <form action="{{ route('pengiriman.simpanMulti') }}" method="POST">
                    @csrf

                    <!-- Ambil data pembeli dari item pertama -->
                    @if(count($pembelians) > 0)
                        <input type="hidden" name="pembeli_id" value="{{ $pembelians[0]->id_pembeli }}">
                        <div class="mb-3">
                            <p><strong>Pembeli:</strong> {{ $pembelians[0]->nama_pembeli }}</p>
                            <p><strong>Alamat:</strong> {{ $pembelians[0]->alamat_pengiriman }}</p>
                        </div>
                    @endif

                    <!-- Tabel item barang -->
                    <div class="table-responsive mb-3">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Barang</th>
                                    <th>Pembelian</th>
                                    <th>Harga Satuan</th>
                                    <th>Jumlah Bayar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $totalBayar = 0; @endphp
                                @foreach($pembelians as $index => $pembelian)
                                    <input type="hidden" name="pembelian_ids[]" value="{{ $pembelian->id_pembelian }}">
                                    @php
                                        $jumlahBayar = $pembelian->jumlah * $pembelian->barang->harga_barang;
                                        $totalBayar += $jumlahBayar;
                                    @endphp
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $pembelian->barang->nama_barang }}</td>
                                        <td>{{ $pembelian->jumlah }}</td>
                                        <td>{{ number_format($pembelian->barang->harga_barang, 0, ',', '.') }}</td>
                                        <td>{{ number_format($jumlahBayar, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-end">Total Bayar</th>
                                    <th>{{ number_format($totalBayar, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Pengiriman</label>
                        <input type="date" name="tanggal_pengiriman" class="form-control" required>
                        @error('tanggal_pengiriman')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Pengiriman</label>
                        <input type="text" name="jenis_pengiriman" class="form-control" required>
                        @error('jenis_pengiriman')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('pengiriman.index') }}" class="btn btn-secondary">Batal</a>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection
