@extends('layouts.app')

@section('title', $account->exists ? 'Edit Akun' : 'Tambah Akun')
@section('heading', 'Daftar Akun')

@section('content')
<div class="page-header">
    <div>
        @if ($account->exists)
        <h1 class="page-title">Ubah akun</h1>
        <p class="page-description">Perbarui informasi akun pada bagan akun usaha.</p>
        @else
        <h1 class="page-title">Tambah akun</h1>
        <p class="page-description">Tentukan identitas dan klasifikasi akun baru.</p>
        @endif
    </div>
</div>

<section class="card p-3 p-md-4">
    <form method="POST" action="{{ $account->exists ? route('accounts.update', $account) : route('accounts.store') }}">
        @csrf
        @if ($account->exists)
        @method('PUT')
        @endif
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label" for="code">Kode akun</label>
                <input id="code" class="form-control" name="code" value="{{ old('code', $account->code) }}" required>
            </div>
            <div class="col-md-8">
                <label class="form-label" for="name">Nama akun</label>
                <input id="name" class="form-control" name="name" value="{{ old('name', $account->name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="type">Kategori akun</label>
                <select id="type" class="form-select" name="type" required>
                    @foreach (['Asset' => 'Aset', 'Liability' => 'Liabilitas', 'Equity' => 'Ekuitas', 'Revenue' => 'Pendapatan', 'Expense' => 'Beban'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('type', $account->type) === $value)>
                        {{ $label }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="normal-balance">Saldo normal</label>
                <select id="normal-balance" class="form-select" name="normal_balance" required>
                    <option value="Debit" @selected(old('normal_balance', $account->normal_balance) === 'Debit')>Debit</option>
                    <option value="Credit" @selected(old('normal_balance', $account->normal_balance) === 'Credit')>Kredit</option>
                </select>
                <div class="form-text">Saldo normal menentukan sisi pencatatan utama untuk akun ini.</div>
            </div>
            <div class="col-12">
                <label class="form-label" for="description">Keterangan</label>
                <input id="description" class="form-control" name="description"
                    value="{{ old('description', $account->description) }}">
            </div>
        </div>
        <div class="mt-4 d-flex flex-wrap gap-2">
            <button class="btn btn-primary px-3" type="submit">Simpan akun</button>
            <a class="btn btn-light px-3" href="{{ route('accounts.index') }}">Batal</a>
        </div>
    </form>
</section>
@endsection