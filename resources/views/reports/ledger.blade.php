@extends('layouts.app')

@section('title', 'Buku Besar')
@section('heading', 'Buku Besar')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Buku besar</h1>
        <p class="page-description">Lihat pergerakan debit dan kredit pada setiap akun.</p>
    </div>
</div>

<section class="card p-3 p-md-4 mb-3">
    <form class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label" for="from">Dari tanggal</label>
            <input id="from" type="date" name="from" class="form-control"
                value="{{ request('from', now()->startOfMonth()->toDateString()) }}">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="to">Sampai tanggal</label>
            <input id="to" type="date" name="to" class="form-control"
                value="{{ request('to', now()->endOfMonth()->toDateString()) }}">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="account">Akun</label>
            <select id="account" class="form-select" name="account_id">
                <option value="">Semua akun</option>
                @foreach ($accounts as $account)
                <option value="{{ $account->id }}" @selected(request('account_id')==$account->id)>
                    {{ $account->code }} - {{ $account->name }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-dark w-100" type="submit">Tampilkan</button>
        </div>
    </form>
</section>

<section class="card p-3 p-md-4">
    <div class="mb-3">
        <h2 class="section-title">Mutasi akun</h2>
        <p class="muted small mt-1">Rincian jurnal yang tercatat selama periode laporan.</p>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Akun</th>
                    <th>Keterangan</th>
                    <th class="text-end">Debit (Rp)</th>
                    <th class="text-end">Kredit (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lines as $line)
                <tr>
                    <td>{{ $line->entry->transaction_date->format('d/m/Y') }}</td>
                    <td>{{ $line->account->code }} - {{ $line->account->name }}</td>
                    <td>{{ $line->entry->description }}</td>
                    <td class="text-end">
                        @if ($line->debit)
                        {{ number_format($line->debit, 0, ',', '.') }}
                        @else
                        <span class="muted">—</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @if ($line->credit)
                        {{ number_format($line->credit, 0, ',', '.') }}
                        @else
                        <span class="muted">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center muted py-4">Tidak ada mutasi pada periode ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection