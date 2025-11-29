@extends('backend.layouts.app')

@section('title', 'Edit Akun')

@section('content')

<div class="py-3 py-lg-4">
    <div class="row">
        <div class="col-lg-6">
            <h4 class="page-title mb-0">Edit Akun</h4>
        </div>
        <div class="col-lg-6">
            <div class="d-none d-lg-block">
                <ol class="breadcrumb m-0 float-end">
                    <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">List Akun</a></li>
                    <li class="breadcrumb-item active">Edit Akun</li>
                </ol>
            </div>
        </div>
    </div>
</div>

{{-- Error Message --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Form Edit Akun</h4>
                <p class="card-subtitle mb-4 font-size-13">Silakan perbarui data akun dengan benar.</p>

                <form action="{{ route('admin.updateakun', $akun->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- USERNAME --}}
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" 
                               name="username" 
                               class="form-control"
                               value="{{ old('username', $akun->username) }}"
                               required>
                    </div>

                    {{-- EMAIL --}}
                    <div class="mb-3">
                        <label class="form-label">Email (Opsional)</label>
                        <input type="email" 
                               name="email" 
                               class="form-control"
                               value="{{ old('email', $akun->email) }}">
                    </div>

                    {{-- PASSWORD --}}
                    <div class="mb-3">
                        <label class="form-label">Password (Kosongkan jika tidak diganti)</label>
                        <input type="password" 
                               name="password" 
                               class="form-control"
                               placeholder="Isi jika ingin mengganti password">
                    </div>

                    {{-- ROLE --}}
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-control" required>
                            <option value="admin" {{ $akun->role == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="cs layer 1" {{ $akun->role == 'cs layer 1' ? 'selected' : '' }}>Cs layer 1</option>
                            <option value="cs layer 2" {{ $akun->role == 'cs layer 2' ? 'selected' : '' }}>Cs layer 2</option>
                            <option value="pelanggan" {{ $akun->role == 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.index') }}" class="btn btn-secondary">Batal</a>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection
