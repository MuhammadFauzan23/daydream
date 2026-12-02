@extends('layouts.app')

@section('title', 'Laba Rugi')
@section('heading', 'Laporan Laba Rugi')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Laporan laba rugi</h1>
        <p class="page-description">Ringkasan pendapatan dan beban usaha untuk periode yang dipilih.</p>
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
    <div class="mb-3">
        <h2 class="section-title">Hasil usaha</h2>
        <p class="muted small mt-1">Pendapatan dikurangi beban untuk menghasilkan laba atau rugi bersih.</p>
    </div>
    <div class="d-flex justify-content-between gap-3 py-3 border-bottom">
        <span>Total pendapatan</span>
        <strong>Rp {{ number_format($revenue, 0, ',', '.') }}</strong>
    </div>
    <div class="d-flex justify-content-between gap-3 py-3 border-bottom">
        <span>Total beban</span>
        <strong>Rp {{ number_format($expense, 0, ',', '.') }}</strong>
    </div>
    @php($netResult = $revenue - $expense)
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 py-4">
        {{-- Selisih positif adalah laba bersih; selisih negatif ditampilkan sebagai nilai rugi. --}}
        @if ($netResult >= 0)
        <strong class="fs-6">Laba bersih</strong>
        <strong class="fs-5 text-success">Rp {{ number_format($netResult, 0, ',', '.') }}</strong>
        @else
        <strong class="fs-6">Rugi bersih</strong>
        <strong class="fs-5 text-danger">Rp {{ number_format(abs($netResult), 0, ',', '.') }}</strong>
        @endif
    </div>
    <div>
        <a class="btn btn-outline-primary" href="{{ route('reports.export', [
                'from' => request('from', now()->startOfMonth()->toDateString()),
                'to' => request('to', now()->endOfMonth()->toDateString()),
            ]) }}">
            <i class="bi bi-download me-1"></i>Ekspor jurnal CSV
        </a>
    </div>
</section>
@endsection