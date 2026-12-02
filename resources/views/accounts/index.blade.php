@extends('layouts.app')

@section('title', 'Daftar Akun')
@section('heading', 'Daftar Akun')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Daftar akun</h1>
        <p class="page-description">Susun akun aset, kewajiban, modal, pendapatan, dan beban usaha.</p>
    </div>
    <a class="btn btn-primary px-3 py-2" href="{{ route('accounts.create') }}">
        <i class="bi bi-plus-lg me-1"></i>Tambah akun
    </a>
</div>

<section class="card p-3 p-md-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h2 class="section-title">Bagan akun</h2>
            <p class="muted small mt-1">Akun aktif dapat dipilih saat mencatat jurnal.</p>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama akun</th>
                    <th>Kategori</th>
                    <th>Saldo normal</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($accounts as $account)
                <tr>
                    <td class="fw-semibold">{{ $account->code }}</td>
                    <td>{{ $account->name }}</td>
                    <td><span class="badge bg-light text-dark">{{ $account->type }}</span></td>
                    <td>{{ $account->normal_balance }}</td>
                    <td>
                        @if ($account->is_active)
                        <span class="badge rounded-pill bg-success-subtle text-success">Aktif</span>
                        @else
                        <span class="badge rounded-pill bg-secondary-subtle text-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-light" href="{{ route('accounts.edit', $account) }}"
                            aria-label="Ubah {{ $account->name }}" title="Ubah akun">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form class="d-inline" method="POST" action="{{ route('accounts.destroy', $account) }}"
                            onsubmit="return confirm('Hapus akun ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger" type="submit"
                                aria-label="Hapus {{ $account->name }}" title="Hapus akun">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center muted py-4">
                        Belum ada akun. Tambahkan akun agar transaksi dapat dicatat dengan benar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $accounts->links() }}</div>
</section>
@endsection