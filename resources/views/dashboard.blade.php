@extends('layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Ringkasan Keuangan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Ringkasan Keuangan</h1>
        <p class="page-description">Pantau kinerja usaha dan pencatatan terbaru Anda.</p>
    </div>
    <a href="{{ route('journals.create') }}" class="btn btn-primary px-3 py-2">
        <i class="bi bi-plus-lg me-1"></i> Catat Transaksi
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <section class="card metric-card h-100">
            <div class="metric-label">
                <span class="metric-icon"><i class="bi bi-arrow-down-left"></i></span>
                Pendapatan bulan ini
            </div>
            <div class="metric">Rp {{ number_format($income, 0, ',', '.') }}</div>
            <small class="metric-note">{{ now()->translatedFormat('F Y') }} · berdasarkan jurnal tercatat</small>
        </section>
    </div>
    <div class="col-md-4">
        <section class="card metric-card h-100">
            <div class="metric-label">
                <span class="metric-icon expense"><i class="bi bi-arrow-up-right"></i></span>
                Beban bulan ini
            </div>
            <div class="metric">Rp {{ number_format($expense, 0, ',', '.') }}</div>
            <small class="metric-note">Total beban pada periode berjalan</small>
        </section>
    </div>
    <div class="col-md-4">
        <section class="card metric-card h-100">
            <div class="metric-label">
                <span class="metric-icon profit"><i class="bi bi-wallet2"></i></span>
                Laba / rugi sementara
            </div>
            {{-- Alur bisnis: laba periode ini adalah pendapatan dikurangi beban. --}}
            @if ($income - $expense >= 0)
            <div class="metric text-success">Rp {{ number_format($income - $expense, 0, ',', '.') }}</div>
            <small class="metric-note">Selisih positif tercatat sebagai laba sementara</small>
            @else
            <div class="metric text-danger">Rp {{ number_format(abs($income - $expense), 0, ',', '.') }}</div>
            <small class="metric-note">Selisih negatif tercatat sebagai rugi sementara</small>
            @endif
        </section>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <section class="card h-100 p-4">
            <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                <div>
                    <h2 class="section-title">Aktivitas jurnal</h2>
                    <p class="muted small mt-1">Pergerakan debit dan kredit tahun {{ now()->year }}</p>
                </div>
                <a href="{{ route('journals.index') }}" class="small text-decoration-none">Lihat jurnal</a>
            </div>
            <div class="chart-wrap">
                <canvas id="financeChart" height="110" aria-label="Grafik debit dan kredit tahun ini"></canvas>
            </div>
        </section>
    </div>
    <div class="col-lg-4">
        <section class="card h-100 p-4">
            <h2 class="section-title mb-3">Akses cepat</h2>
            <a class="btn btn-light text-start mb-2 p-3" href="{{ route('accounts.index') }}">
                <i class="bi bi-journal-bookmark text-success me-2"></i>Kelola daftar akun
            </a>
            <a class="btn btn-light text-start mb-2 p-3" href="{{ route('reports.trial') }}">
                <i class="bi bi-calculator text-success me-2"></i>Lihat neraca saldo
            </a>
            <a class="btn btn-light text-start p-3" href="{{ route('reports.income') }}">
                <i class="bi bi-graph-up-arrow text-success me-2"></i>Laporan laba rugi
            </a>
        </section>
    </div>

    <div class="col-12">
        <section class="card p-3 p-md-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h2 class="section-title">Transaksi terbaru</h2>
                    <p class="muted small mt-1">Jurnal terakhir yang dicatat untuk usaha Anda</p>
                </div>
                <a href="{{ route('journals.index') }}" class="btn btn-light btn-sm">Semua transaksi</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>No. jurnal</th>
                            <th>Keterangan</th>
                            <th class="text-end">Total debit</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recent as $entry)
                        <tr>
                            <td>{{ $entry->transaction_date->format('d M Y') }}</td>
                            <td class="fw-semibold">{{ $entry->entry_number }}</td>
                            <td>{{ $entry->description }}</td>
                            <td class="text-end">Rp {{ number_format($entry->lines->sum('debit'), 0, ',', '.') }}</td>
                            <td><span class="badge badge-soft">Tercatat</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center muted py-4">
                                Belum ada transaksi. Catat transaksi pertama untuk mulai melihat ringkasan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const chartElement = document.getElementById('financeChart');

    if (chartElement) {
        new Chart(chartElement, {
            type: 'bar',
            data: {
                labels: @json($chart->map(fn ($item) => \Carbon\Carbon::create()->month($item->month)->translatedFormat('M'))),
                datasets: [{
                        label: 'Debit',
                        data: @json($chart->pluck('debit')),
                        backgroundColor: '#4d9877',
                        borderRadius: 5,
                        maxBarThickness: 30,
                    },
                    {
                        label: 'Kredit',
                        data: @json($chart->pluck('credit')),
                        backgroundColor: '#9ab9aa',
                        borderRadius: 5,
                        maxBarThickness: 30,
                    },
                ],
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            boxWidth: 7
                        },
                    },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#edf1ef'
                        },
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    },
                },
            },
        });
    }
</script>
@endpush