@extends('layouts.app')

@section('title', 'Input Transaksi')
@section('heading', 'Jurnal Umum')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Catat transaksi</h1>
        <p class="page-description">Setiap transaksi dicatat pada minimal dua akun; total debit harus sama dengan kredit.</p>
    </div>
</div>

@php
$journalLines = old('lines', [[], []]);
if (!is_array($journalLines)) {
$journalLines = [[], []];
}
$journalLines = array_values($journalLines);
while (count($journalLines) < 2) {
    $journalLines[]=[];
    }
    @endphp

    <form id="journalForm" method="POST" action="{{ route('journals.store') }}">
    @csrf

    <section class="card p-3 p-md-4 mb-3">
        <h2 class="section-title mb-3">Informasi transaksi</h2>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label" for="transaction-date">Tanggal transaksi</label>
                <input id="transaction-date" type="date" class="form-control" name="transaction_date"
                    value="{{ old('transaction_date', now()->toDateString()) }}" required>
            </div>
            <div class="col-md-8">
                <label class="form-label" for="description">Keterangan transaksi</label>
                <input id="description" class="form-control" name="description"
                    value="{{ old('description') }}" placeholder="Contoh: Pembelian perlengkapan kantor" required>
            </div>
        </div>
    </section>

    <section class="card p-3 p-md-4">
        <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
            <div>
                <h2 class="section-title">Rincian jurnal</h2>
                <p class="muted small mt-1">Pilih akun lalu masukkan nilai pada sisi debit atau kredit.</p>
            </div>
            <button type="button" class="btn btn-outline-primary btn-sm" id="addLine">
                <i class="bi bi-plus-lg me-1"></i>Tambah baris
            </button>
        </div>

        <div class="table-responsive">
            <table class="table align-middle" id="lines">
                <thead>
                    <tr>
                        <th style="min-width: 260px">Akun</th>
                        <th style="min-width: 150px">Debit (Rp)</th>
                        <th style="min-width: 150px">Kredit (Rp)</th>
                        <th aria-label="Aksi"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($journalLines as $index => $oldLine)
                    @php($oldLine = is_array($oldLine) ? $oldLine : [])
                    <tr>
                        <td>
                            <select class="form-select" name="lines[{{ $index }}][account_id]" required>
                                <option value="">Pilih akun</option>
                                @foreach ($accounts as $account)
                                <option value="{{ $account->id }}"
                                    @selected(($oldLine['account_id'] ?? '' )==$account->id)>
                                    {{ $account->code }} - {{ $account->name }}
                                </option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" inputmode="numeric" autocomplete="off"
                                    class="form-control rupiah-input debit"
                                    name="lines[{{ $index }}][debit]"
                                    value="{{ $oldLine['debit'] ?? '0' }}"
                                    aria-label="Debit dalam rupiah">
                            </div>
                        </td>
                        <td>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" inputmode="numeric" autocomplete="off"
                                    class="form-control rupiah-input credit"
                                    name="lines[{{ $index }}][credit]"
                                    value="{{ $oldLine['credit'] ?? '0' }}"
                                    aria-label="Kredit dalam rupiah">
                            </div>
                        </td>
                        <td>
                            <button type="button" class="btn btn-light text-danger remove" aria-label="Hapus baris">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="row justify-content-end">
            <div class="col-md-5 col-lg-4">
                <div class="d-flex justify-content-between py-2">
                    <span class="muted">Total debit</span>
                    <strong id="totalDebit">Rp 0</strong>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span class="muted">Total kredit</span>
                    <strong id="totalCredit">Rp 0</strong>
                </div>
                <div class="d-flex justify-content-between border-top pt-3 mt-1">
                    <span class="muted">Keseimbangan jurnal</span>
                    <strong id="balanceStatus" class="text-danger" aria-live="polite">Belum seimbang</strong>
                </div>
            </div>
        </div>

        <div class="mt-4 d-flex flex-wrap gap-2">
            <button class="btn btn-primary px-3" type="submit">Simpan jurnal</button>
            <a class="btn btn-light px-3" href="{{ route('journals.index') }}">Batal</a>
        </div>
    </section>
    </form>
    @endsection

    @push('scripts')
    <script>
        const journalRows = document.querySelector('#lines tbody');
        const addLineButton = document.getElementById('addLine');
        const journalForm = document.getElementById('journalForm');
        const accountOptions = journalRows.querySelector('select[name$="[account_id]"]').innerHTML;
        let nextLineIndex = journalRows.rows.length;

        function formatRupiahInput(input, keepCursor = true) {
            const cursorPosition = input.selectionStart ?? input.value.length;
            const digitsBeforeCursor = input.value.slice(0, cursorPosition).replace(/\D/g, '').length;
            const digits = input.value.replace(/\D/g, '');

            input.value = digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

            if (!keepCursor) {
                return;
            }

            let newCursorPosition = 0;
            let digitsSeen = 0;
            while (newCursorPosition < input.value.length && digitsSeen < digitsBeforeCursor) {
                if (/\d/.test(input.value[newCursorPosition])) {
                    digitsSeen += 1;
                }
                newCursorPosition += 1;
            }

            input.setSelectionRange(newCursorPosition, newCursorPosition);
        }

        function amountFromInput(input) {
            return Number(input.value.replace(/\D/g, '')) || 0;
        }

        function addJournalLine() {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>
                    <select class="form-select" name="lines[${nextLineIndex}][account_id]" required>
                        ${accountOptions}
                    </select>
                </td>
                <td>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="text" inputmode="numeric" autocomplete="off"
                            class="form-control rupiah-input debit"
                            name="lines[${nextLineIndex}][debit]" value="0" aria-label="Debit dalam rupiah">
                    </div>
                </td>
                <td>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="text" inputmode="numeric" autocomplete="off"
                            class="form-control rupiah-input credit"
                            name="lines[${nextLineIndex}][credit]" value="0" aria-label="Kredit dalam rupiah">
                    </div>
                </td>
                <td>
                    <button type="button" class="btn btn-light text-danger remove" aria-label="Hapus baris">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </td>
            `;

            journalRows.append(row);
            nextLineIndex += 1;
        }

        function updateJournalTotals() {
            let debitTotal = 0;
            let creditTotal = 0;

            journalRows.querySelectorAll('.debit').forEach((input) => {
                debitTotal += amountFromInput(input);
            });
            journalRows.querySelectorAll('.credit').forEach((input) => {
                creditTotal += amountFromInput(input);
            });

            document.getElementById('totalDebit').textContent =
                `Rp ${debitTotal.toLocaleString('id-ID')}`;
            document.getElementById('totalCredit').textContent =
                `Rp ${creditTotal.toLocaleString('id-ID')}`;

            const isBalanced = debitTotal > 0 && debitTotal === creditTotal;
            const status = document.getElementById('balanceStatus');

            // Jurnal dapat disimpan sebagai pencatatan yang seimbang saat debit dan kredit sama.
            if (isBalanced) {
                status.textContent = 'Seimbang';
                status.className = 'text-success';
            } else {
                status.textContent = 'Belum seimbang';
                status.className = 'text-danger';
            }
        }

        journalRows.querySelectorAll('.rupiah-input').forEach((input) => {
            formatRupiahInput(input, false);
        });

        addLineButton.addEventListener('click', addJournalLine);
        journalRows.addEventListener('click', (event) => {
            const removeButton = event.target.closest('.remove');

            if (!removeButton || journalRows.rows.length <= 2) {
                return;
            }

            removeButton.closest('tr').remove();
            updateJournalTotals();
        });
        journalRows.addEventListener('input', (event) => {
            if (event.target.matches('.rupiah-input')) {
                formatRupiahInput(event.target);
            }
            updateJournalTotals();
        });
        journalForm.addEventListener('submit', () => {
            journalRows.querySelectorAll('.rupiah-input').forEach((input) => {
                input.value = input.value.replace(/\D/g, '') || '0';
            });
        });

        updateJournalTotals();
    </script>
    @endpush