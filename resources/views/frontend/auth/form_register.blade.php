@extends('frontend.templates.header')
@section('title', 'Registrasi Pelanggan')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card auth-card">
                <div class="card-body p-4">
                    <h3 class="text-center mb-3">Registrasi BPH MIGAS</h3>
                    <p class="text-center mb-3">Silakan registrasi untuk melanjutkan</p>

                    <form method="POST" action="{{ route('register.post') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Masukan username" required>
                            @error('username')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Masukan email" required>
                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukan password" required>
                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi password" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Daftar</button>

                        <div class="text-center mt-3">
                            <small>Sudah punya akun? 
                                <a href="{{ route('login') }}" class="text-primary">Login di sini</a>
                            </small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
     </div>
</div>
@endsection
