@extends('layouts.app')

@section('title', 'Profil Saya')
@section('heading', 'Profil Saya')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Profil saya</h1>
        <p class="page-description">Perbarui informasi akun dan identitas usaha Anda.</p>
    </div>
</div>

<section class="card p-3 p-md-4">
    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="name">Nama lengkap</label>
                <input id="name" class="form-control" name="name"
                    value="{{ old('name', auth()->user()->name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="username">Username</label>
                <input id="username" class="form-control" name="username"
                    value="{{ old('username', auth()->user()->username) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="email">Email</label>
                <input id="email" type="email" class="form-control" name="email"
                    value="{{ old('email', auth()->user()->email) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="phone">Nomor telepon</label>
                <input id="phone" class="form-control" name="phone"
                    value="{{ old('phone', auth()->user()->phone) }}">
            </div>
            <div class="col-12">
                <label class="form-label" for="business-name">Nama usaha / UMKM</label>
                <input id="business-name" class="form-control" name="business_name"
                    value="{{ old('business_name', auth()->user()->business_name) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="password">Password baru <span class="fw-normal">(opsional)</span></label>
                <input id="password" type="password" class="form-control" name="password" minlength="8"
                    autocomplete="new-password">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="password-confirmation">Konfirmasi password baru</label>
                <input id="password-confirmation" type="password" class="form-control"
                    name="password_confirmation" minlength="8" autocomplete="new-password">
            </div>
        </div>
        <div class="mt-4">
            <button class="btn btn-primary px-3" type="submit">Simpan perubahan</button>
        </div>
    </form>
</section>
@endsection