@extends('layouts.app')

@section('title', 'Neraca Saldo')
@section('heading', 'Neraca Saldo')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Neraca saldo</h1>
        <p class="page-description">Periksa saldo debit dan kredit akun pada periode yang dipilih.</p>
    </div>
</div>

<section class="card p-3 p-md-4 mb-3">
    <form class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label" for="from">Dari tanggal</label>
            <input id="from" type="date" name="from" class="form-control"
                value="{{ request('from', now()->startOfMonth()->toDateString()) }}">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="to">Sampai tanggal</label>
            <input id="to" type="date" name="to" class="form-control"
                value="{{ request('to', now()->endOfMonth()->toDateString()) }}">
        </div>
        <div class="col-md-3">
            <button class="btn btn-dark px-4" type="submit">Tampilkan laporan</button>
        </div>
    </form>
</section>

<section class="card p-3 p-md-4">
    <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
        <div>
            <h2 class="section-title">Saldo per akun</h2>
            <p class="muted small mt-1">Jumlah debit dan kredit seharusnya sama.</p>
        </div>
    </div>
    @php
    $debitTotal = 0;
    $creditTotal = 0;
    @endphp
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Kode akun</th>
                    <th>Nama akun</th>
                    <th class="text-end">Debit (Rp)</th>
                    <th class="text-end">Kredit (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                @php
                $debitTotal += $row->debit;
                $creditTotal += $row->credit;
                @endphp
                <tr>
                    <td class="fw-semibold">{{ $row->account->code }}</td>
                    <td>{{ $row->account->name }}</td>
                    <td class="text-end">{{ number_format($row->debit, 0, ',', '.') }}</td>
                    <td class="text-end">{{ number_format($row->credit, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center muted py-4">Belum ada saldo pada periode ini.</td>
                </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="fw-bold">
                    <th colspan="2">Total</th>
                    <th class="text-end">{{ number_format($debitTotal, 0, ',', '.') }}</th>
                    <th class="text-end">{{ number_format($creditTotal, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
    <div class="mt-3">
        {{-- Neraca saldo yang benar menunjukkan jumlah debit dan kredit yang sama. --}}
        @if ($debitTotal === $creditTotal)
        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">Seimbang</span>
        @else
        <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis px-3 py-2">Perlu pemeriksaan</span>
        @endif
    </div>
</section>
@endsection