@extends('frontend.templates.header')
@section('title', 'Login BPH MIGAS')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card auth-card">
                <div class="row g-0">
                    <div class="col-md-6 auth-image"></div>
                    <div class="col-md-6 d-flex align-items-center">
                        <div class="card-body p-4 w-100">
                            <div class="auth-header text-center mb-4">
                                <h3>Login BPH MIGAS</h3>
                                <p class="mb-0">Silakan masuk untuk melanjutkan</p>
                            </div>

                            <form method="POST" action="{{ route('login.post') }}">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Username</label>
                                    <input type="text" name="username" class="form-control form-control-lg" placeholder="Masukan username" required autofocus>
                                    @error('username')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3 position-relative">
                                    <label class="form-label fw-semibold">Password</label>
                                    <input type="password" id="password" name="password" class="form-control form-control-lg" placeholder="Masukan password" required>
                                    <span class="position-absolute top-50 end-0 translate-middle-y me-3" style="cursor:pointer;" onclick="togglePassword()">
                                        <i class="fa fa-eye" id="toggleIcon"></i>
                                    </span>
                                    @error('password')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary w-100 btn-lg mb-2">
                                    <i class="fa fa-sign-in-alt me-1"></i> Login
                                </button>

                                <div class="text-center mt-3">
                                    <small>Belum punya akun?
                                        <a href="{{ route('register') }}" class="text-primary">Lakukan Registrasi</a>
                                    </small>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
     </div>
</div>

@push('scripts')
<script>
function togglePassword() {
    let passwordInput = document.getElementById('password');
    let icon = document.getElementById('toggleIcon');
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "timeOut": "3000"
    };

    @if(session('success'))
        toastr.success("{{ session('success') }}");
    @endif

    @if(session('error'))
        toastr.error("{{ session('error') }}");
    @endif
</script>
@endpush

@endsection
