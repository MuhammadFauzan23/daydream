@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('heading', 'Manajemen Pengguna')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Manajemen pengguna</h1>
        <p class="page-description">Atur siapa yang dapat mengakses pembukuan usaha.</p>
    </div>
</div>

<section class="card p-3 p-md-4 mb-3">
    <div class="mb-3">
        <h2 class="section-title">Tambah pengguna</h2>
        <p class="muted small mt-1">Pengguna baru dapat masuk menggunakan username dan kata sandi awal.</p>
    </div>
    <form method="POST" action="{{ route('users.store') }}">
        @csrf
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label" for="name">Nama</label>
                <input id="name" class="form-control" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="username">Username</label>
                <input id="username" class="form-control" name="username" value="{{ old('username') }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="password">Password awal</label>
                <input id="password" type="password" class="form-control" name="password" minlength="8" required>
            </div>
            <div class="col-md-2">
                <label class="form-label" for="role">Peran</label>
                <select id="role" class="form-select" name="role">
                    <option>Karyawan</option>
                    <option>Pemilik</option>
                    <option>Developer</option>
                </select>
            </div>
            <div class="col-md-1">
                <button class="btn btn-primary w-100" type="submit" aria-label="Tambah pengguna">
                    <i class="bi bi-plus-lg"></i>
                </button>
            </div>
        </div>
    </form>
</section>

<section class="card p-3 p-md-4">
    <div class="mb-3">
        <h2 class="section-title">Pengguna terdaftar</h2>
        <p class="muted small mt-1">Daftar akun yang memiliki akses ke pembukuan ini.</p>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Peran</th>
                    <th>Gaji</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                <tr>
                    <td class="fw-semibold">{{ $user->name }}</td>
                    <td>{{ $user->username }}</td>
                    <td><span class="badge badge-soft">{{ $user->role }}</span></td>
                    <td>Rp {{ number_format($user->salary, 0, ',', '.') }}</td>
                    <td class="text-end">
                        <form method="POST" action="{{ route('users.destroy', $user) }}"
                            onsubmit="return confirm('Hapus pengguna ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger" type="submit"
                                aria-label="Hapus {{ $user->name }}" title="Hapus pengguna">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center muted py-4">Belum ada pengguna lain.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $users->links() }}</div>
</section>
@endsection