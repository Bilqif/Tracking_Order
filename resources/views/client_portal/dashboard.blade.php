@extends('layouts.client_portal')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_heading', 'Ringkasan pesanan')

@php
    $badgeForStatus = fn ($s) => match ($s) {
        'pengemasan' => 'badge-warning',
        'pengiriman' => 'badge-primary',
        'selesai' => 'badge-success',
        default => 'badge-secondary',
    };

    $stepIndexForStatus = fn ($s) => match ($s) {
        'pengemasan' => 1,
        'pengiriman' => 2,
        'selesai' => 3,
        default => 0,
    };

    $titleForStatus = fn ($s) => match ($s) {
        'pengemasan' => 'Pesanan dalam pengemasan',
        'pengiriman' => 'Pesanan dalam pengiriman',
        'selesai' => 'Pesanan telah tiba',
        default => 'Status pesanan',
    };
@endphp

@push('styles')
<style>
    .portal-stepper {
        --portal-stepper-active: #2d7a72;
        --portal-stepper-inactive: rgba(45, 122, 114, 0.25);
        --portal-stepper-line: rgba(45, 122, 114, 0.22);
    }

    .portal-stepper .portal-stepper-title {
        font-weight: 700;
        color: var(--portal-stepper-active);
        line-height: 1.1;
        margin-bottom: .35rem;
        font-size: .9rem;
        white-space: nowrap;
    }

    .portal-stepper .portal-stepper-track {
        display: grid;
        grid-template-columns: 12px 1fr 12px 1fr 12px;
        align-items: center;
        gap: .4rem;
    }

    .portal-stepper .portal-stepper-dot {
        width: 12px;
        height: 12px;
        border-radius: 999px;
        background: var(--portal-stepper-inactive);
    }

    .portal-stepper .portal-stepper-dot.active {
        background: var(--portal-stepper-active);
    }

    .portal-stepper .portal-stepper-dot.done {
        background: var(--portal-stepper-active);
        position: relative;
    }

    .portal-stepper .portal-stepper-dot.done::after {
        content: "✓";
        position: absolute;
        inset: 0;
        display: grid;
        place-items: center;
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        line-height: 1;
    }

    .portal-stepper .portal-stepper-line {
        height: 3px;
        border-radius: 999px;
        background: var(--portal-stepper-line);
        width: 100%;
    }

    .portal-stepper .portal-stepper-line.active {
        background: var(--portal-stepper-active);
    }

    .portal-stepper .portal-stepper-labels {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        margin-top: .35rem;
        font-size: .75rem;
        color: #6c757d;
    }

    .portal-stepper .portal-stepper-labels span {
        text-align: center;
        white-space: nowrap;
    }

    .portal-stepper .portal-stepper-labels span.active {
        color: var(--portal-stepper-active);
        font-weight: 700;
    }

    .portal-stepper-cell {
        min-width: 360px;
    }

    @media (max-width: 576px) {
        .portal-stepper-cell { min-width: 280px; }
        .portal-stepper .portal-stepper-title { font-size: .85rem; }
        .portal-stepper .portal-stepper-labels { font-size: .7rem; }
    }
</style>
@endpush

@section('content')
<div id="portal-route-config" class="d-none" data-pesanan-base="{{ url('/client-portal/pesanan') }}"></div>
<p class="text-sm text-muted mb-4" id="portal-sync-hint">
    Data pesanan sama dengan yang dikelola operator. Status diperbarui otomatis setiap beberapa detik.
    Saat status <strong>pengiriman</strong> atau <strong>selesai</strong>, Anda dapat mengirim foto dan catatan bukti penerimaan ke operator.
    <span id="portal-last-sync" class="font-weight-bold text-dark"></span>
</p>

<div class="row">
    <div class="col-lg-3 col-md-6 col-12 mb-4">
        <div class="card">
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-8">
                        <p class="text-sm mb-0 text-uppercase font-weight-bold text-muted">Total pesanan</p>
                        <h5 class="font-weight-bolder mb-0 mt-1" id="portal-count-total">{{ $counts['total'] }}</h5>
                    </div>
                    <div class="col-4 text-end">
                        <div class="icon icon-shape bg-gradient-info shadow text-center border-radius-md">
                            <i class="ni ni-box-2 text-lg text-white" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12 mb-4">
        <div class="card">
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-8">
                        <p class="text-sm mb-0 text-uppercase font-weight-bold text-muted">Pengemasan</p>
                        <h5 class="font-weight-bolder mb-0 mt-1" id="portal-count-pengemasan">{{ $counts['pengemasan'] }}</h5>
                    </div>
                    <div class="col-4 text-end">
                        <div class="icon icon-shape bg-gradient-warning shadow text-center border-radius-md">
                            <i class="ni ni-box-2 text-lg text-white" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12 mb-4">
        <div class="card">
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-8">
                        <p class="text-sm mb-0 text-uppercase font-weight-bold text-muted">Pengiriman</p>
                        <h5 class="font-weight-bolder mb-0 mt-1" id="portal-count-pengiriman">{{ $counts['pengiriman'] }}</h5>
                    </div>
                    <div class="col-4 text-end">
                        <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                            <i class="ni ni-delivery-fast text-lg text-white" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12 mb-4">
        <div class="card">
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-8">
                        <p class="text-sm mb-0 text-uppercase font-weight-bold text-muted">Selesai</p>
                        <h5 class="font-weight-bolder mb-0 mt-1" id="portal-count-selesai">{{ $counts['selesai'] }}</h5>
                    </div>
                    <div class="col-4 text-end">
                        <div class="icon icon-shape bg-gradient-success shadow text-center border-radius-md">
                            <i class="ni ni-check-bold text-lg text-white" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header pb-0">
        <h6 class="mb-0">Pesanan saya</h6>
        <p class="text-sm text-muted mb-0">Daftar tracking untuk akun Anda</p>
    </div>
    <div class="card-body px-0 pt-0">
        <div class="table-responsive">
            <table class="table align-items-center mb-0">
                <thead>
                    <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Id</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama barang</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Jumlah</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tanggal</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Progress</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Bukti terima</th>
                    </tr>
                </thead>
                <tbody id="portal-trackings-tbody">
                    @forelse ($trackings as $t)
                        @php
                            $canReceipt = in_array($t->status, ['pengiriman', 'selesai'], true);
                            $hasReceipt = $t->received_submitted_at !== null;
                        @endphp
                        <tr>
                            <td class="text-sm">{{ $loop->iteration }}</td>
                            <td class="text-sm font-weight-bold">{{ $t->nama_barang }}</td>
                            <td class="text-sm">{{ $t->jumlah }}</td>
                            <td class="text-sm">{{ $t->tanggal_pemesanan }}</td>
                            <td><span class="badge {{ $badgeForStatus($t->status) }}">{{ $t->status }}</span></td>
                            @php $step = $stepIndexForStatus($t->status); @endphp
                            <td class="portal-stepper-cell">
                                <div class="portal-stepper">
                                    <div class="portal-stepper-title">{{ $titleForStatus($t->status) }}</div>
                                    <div class="portal-stepper-track" aria-label="Progress tracking">
                                        <div class="portal-stepper-dot {{ $step >= 2 ? 'done' : ($step === 1 ? 'active' : '') }}"></div>
                                        <div class="portal-stepper-line {{ $step >= 2 ? 'active' : '' }}"></div>
                                        <div class="portal-stepper-dot {{ $step >= 3 ? 'done' : ($step === 2 ? 'active' : '') }}"></div>
                                        <div class="portal-stepper-line {{ $step >= 3 ? 'active' : '' }}"></div>
                                        <div class="portal-stepper-dot {{ $step === 3 ? 'active' : '' }}"></div>
                                    </div>
                                    <div class="portal-stepper-labels" aria-hidden="true">
                                        <span class="{{ $step === 1 ? 'active' : '' }}">Sedang Dikemas</span>
                                        <span class="{{ $step === 2 ? 'active' : '' }}">Menuju Alamatmu</span>
                                        <span class="{{ $step === 3 ? 'active' : '' }}">Pesanan Tiba</span>
                                    </div>
                                </div>
                            </td>
                            <td class="text-sm">
                                @if ($canReceipt)
                                    <a href="{{ route('portal.tracking.receipt', $t) }}" class="font-weight-bold">{{ $hasReceipt ? 'Perbarui bukti' : 'Konfirmasi terima' }}</a>
                                @endif
                                @if ($hasReceipt)
                                    <span class="badge bg-gradient-success ms-1">Terkirim operator</span>
                                @elseif (! $canReceipt)
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr class="portal-empty-row">
                            <td colspan="7" class="text-center text-muted py-4 text-sm">Belum ada data tracking untuk akun Anda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const url = @json(route('portal.trackings.data'));
    const badgeClass = { pengemasan: 'badge-warning', pengiriman: 'badge-primary', selesai: 'badge-success' };
    const stepIndex = { pengemasan: 1, pengiriman: 2, selesai: 3 };
    const titleByStatus = {
        pengemasan: 'Pesanan dalam pengemasan',
        pengiriman: 'Pesanan dalam pengiriman',
        selesai: 'Pesanan telah tiba',
    };

    function setText(id, val) {
        const el = document.getElementById(id);
        if (el) el.textContent = val;
    }

    function receiptActionCell(t) {
        const baseEl = document.getElementById('portal-route-config');
        const base = baseEl && baseEl.dataset ? baseEl.dataset.pesananBase : '';
        const url = base ? (base + '/' + t.id + '/konfirmasi-penerimaan') : '#';
        const can = !!t.can_receipt;
        const has = !!t.has_receipt;
        let html = '';
        if (can) {
            html += '<a href="' + escapeHtml(url) + '" class="font-weight-bold text-sm">' + (has ? 'Perbarui bukti' : 'Konfirmasi terima') + '</a>';
        }
        if (has) {
            html += (html ? ' ' : '') + '<span class="badge bg-gradient-success ms-1">Terkirim operator</span>';
        }
        if (!can && !has) {
            html = '<span class="text-muted">—</span>';
        }
        return '<td class="text-sm">' + html + '</td>';
    }

    function progressCell(t) {
        const step = stepIndex[t.status] ?? 0;
        const title = titleByStatus[t.status] ?? 'Status pesanan';

        const dot1 = (step >= 2) ? 'done' : ((step === 1) ? 'active' : '');
        const line1 = (step >= 2) ? 'active' : '';
        const dot2 = (step >= 3) ? 'done' : ((step === 2) ? 'active' : '');
        const line2 = (step >= 3) ? 'active' : '';
        const dot3 = (step === 3) ? 'active' : '';

        const label1 = (step === 1) ? 'active' : '';
        const label2 = (step === 2) ? 'active' : '';
        const label3 = (step === 3) ? 'active' : '';

        return '' +
            '<td class="portal-stepper-cell">' +
                '<div class="portal-stepper">' +
                    '<div class="portal-stepper-title">' + escapeHtml(title) + '</div>' +
                    '<div class="portal-stepper-track" aria-label="Progress tracking">' +
                        '<div class="portal-stepper-dot ' + dot1 + '"></div>' +
                        '<div class="portal-stepper-line ' + line1 + '"></div>' +
                        '<div class="portal-stepper-dot ' + dot2 + '"></div>' +
                        '<div class="portal-stepper-line ' + line2 + '"></div>' +
                        '<div class="portal-stepper-dot ' + dot3 + '"></div>' +
                    '</div>' +
                    '<div class="portal-stepper-labels" aria-hidden="true">' +
                        '<span class="' + label1 + '">Sedang Dikemas</span>' +
                        '<span class="' + label2 + '">Menuju Alamatmu</span>' +
                        '<span class="' + label3 + '">Pesanan Tiba</span>' +
                    '</div>' +
                '</div>' +
            '</td>';
    }

    function renderTable(trackings) {
        const tbody = document.getElementById('portal-trackings-tbody');
        if (!tbody) return;
        tbody.innerHTML = '';
        if (!trackings.length) {
            const tr = document.createElement('tr');
            tr.className = 'portal-empty-row';
            const td = document.createElement('td');
            td.colSpan = 7;
            td.className = 'text-center text-muted py-4 text-sm';
            td.textContent = 'Belum ada data tracking untuk akun Anda.';
            tr.appendChild(td);
            tbody.appendChild(tr);
            return;
        }
        trackings.forEach(function (t, i) {
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td class="text-sm">' + (i + 1) + '</td>' +
                '<td class="text-sm font-weight-bold">' + escapeHtml(t.nama_barang ?? '') + '</td>' +
                '<td class="text-sm">' + escapeHtml(String(t.jumlah ?? '')) + '</td>' +
                '<td class="text-sm">' + escapeHtml(t.tanggal_pemesanan ?? '') + '</td>' +
                '<td><span class="badge ' + (badgeClass[t.status] || 'badge-secondary') + '">' + escapeHtml(t.status ?? '') + '</span></td>' +
                progressCell(t) +
                receiptActionCell(t);
            tbody.appendChild(tr);
        });
    }

    function escapeHtml(s) {
        const d = document.createElement('div');
        d.textContent = s;
        return d.innerHTML;
    }

    function applyPayload(data) {
        if (!data || !data.counts) return;
        setText('portal-count-total', data.counts.total);
        setText('portal-count-pengemasan', data.counts.pengemasan);
        setText('portal-count-pengiriman', data.counts.pengiriman);
        setText('portal-count-selesai', data.counts.selesai);
        renderTable(data.trackings || []);
        const now = new Date();
        setText('portal-last-sync', 'Terakhir diperbarui: ' + now.toLocaleTimeString('id-ID'));
    }

    async function sync() {
        try {
            const r = await fetch(url, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            });
            if (!r.ok) return;
            applyPayload(await r.json());
        } catch (e) { /* abaikan jaringan error */ }
    }

    setInterval(sync, 12000);
})();
</script>
@endpush
