@extends('layouts.app')

@section('title', 'Jurnal Umum')
@section('heading', 'Jurnal Umum')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Jurnal umum</h1>
        <p class="page-description">Telusuri pencatatan transaksi yang membentuk laporan keuangan usaha.</p>
    </div>
    <a class="btn btn-primary px-3 py-2" href="{{ route('journals.create') }}">
        <i class="bi bi-plus-lg me-1"></i>Catat transaksi
    </a>
</div>

<section class="card p-3 p-md-4 mb-3">
    <form class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label" for="from">Dari tanggal</label>
            <input id="from" type="date" name="from" class="form-control" value="{{ request('from') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="to">Sampai tanggal</label>
            <input id="to" type="date" name="to" class="form-control" value="{{ request('to') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="search">Cari keterangan</label>
            <input id="search" class="form-control" name="search" value="{{ request('search') }}"
                placeholder="Nama transaksi atau keterangan">
        </div>
        <div class="col-md-2">
            <button class="btn btn-dark w-100" type="submit">Terapkan filter</button>
        </div>
    </form>
</section>

<section class="card p-3 p-md-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h2 class="section-title">Rincian jurnal</h2>
            <p class="muted small mt-1">Setiap baris menunjukkan akun dan nilai debit atau kreditnya.</p>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>No. jurnal</th>
                    <th>Keterangan</th>
                    <th>Akun</th>
                    <th class="text-end">Debit (Rp)</th>
                    <th class="text-end">Kredit (Rp)</th>
                    <th aria-label="Aksi"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($entries as $entry)
                @foreach ($entry->lines as $line)
                <tr>
                    <td>{{ $loop->first ? $entry->transaction_date->format('d/m/Y') : '' }}</td>
                    <td class="fw-semibold">{{ $loop->first ? $entry->entry_number : '' }}</td>
                    <td>{{ $loop->first ? $entry->description : '' }}</td>
                    <td>{{ $line->account->code }} - {{ $line->account->name }}</td>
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
                    <td class="text-end">
                        @if ($loop->first)
                        <form method="POST" action="{{ route('journals.destroy', $entry) }}"
                            onsubmit="return confirm('Hapus seluruh jurnal ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger" type="submit"
                                aria-label="Hapus jurnal {{ $entry->entry_number }}" title="Hapus jurnal">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
                @empty
                <tr>
                    <td colspan="7" class="text-center muted py-4">
                        Belum ada transaksi yang sesuai dengan filter ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $entries->links() }}</div>
</section>
@endsection