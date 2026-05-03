@extends('layouts.master')
@section('title', 'Dashboard')
@section('page_title', 'Ringkasan')
@section('page_heading', 'Dashboard')

@php
    $badgeForStatus = fn ($s) => match ($s) {
        'pengemasan' => 'badge-warning',
        'pengiriman' => 'badge-primary',
        'selesai' => 'badge-success',
        default => 'badge-secondary',
    };
    $formatOrderDate = function ($d) {
        try {
            return \Carbon\Carbon::parse($d)->format('d M Y');
        } catch (\Throwable $e) {
            return $d;
        }
    };
@endphp

@section('content')

<div class="card-group">
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="d-flex no-block align-items-center">
                        <div>
                            <i class="mdi mdi-emoticon font-20 text-muted"></i>
                            <p class="font-16 m-b-5">User</p>
                        </div>
                        <div class="ml-auto">
                            <h1 class="font-light text-right">{{ $countUser }}</h1>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="progress">
                        <div class="progress-bar bg-info" role="progressbar" style="width: {{ ($countUser / $maxCount) * 100 }}%; height: 6px;" aria-valuenow="{{ $countUser }}" aria-valuemin="0" aria-valuemax="{{ $maxCount }}"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="d-flex no-block align-items-center">
                        <div>
                            <i class="mdi mdi-image font-20  text-muted"></i>
                            <p class="font-16 m-b-5">Barang</p>
                        </div>
                        <div class="ml-auto">
                            <h1 class="font-light text-right">{{ $countBarang }}</h1>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="progress">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ ($countBarang / $maxCount) * 100 }}%; height: 6px;" aria-valuenow="{{ $countBarang }}" aria-valuemin="0" aria-valuemax="{{ $maxCount }}"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="d-flex no-block align-items-center">
                        <div>
                            <i class="mdi mdi-currency-eur font-20 text-muted"></i>
                            <p class="font-16 m-b-5">Client</p>
                        </div>
                        <div class="ml-auto">
                            <h1 class="font-light text-right">{{ $countClient }}</h1>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="progress">
                        <div class="progress-bar bg-purple" role="progressbar" style="width: {{ ($countClient / $maxCount) * 100 }}%; height: 6px;" aria-valuenow="{{ $countClient }}" aria-valuemin="0" aria-valuemax="{{ $maxCount }}"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="d-flex no-block align-items-center">
                        <div>
                            <i class="mdi mdi-poll font-20 text-muted"></i>
                            <p class="font-16 m-b-5">Tracking</p>
                        </div>
                        <div class="ml-auto">
                            <h1 class="font-light text-right">{{ $countTracking }}</h1>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="progress">
                        <div class="progress-bar bg-danger" role="progressbar" style="width: {{ ($countTracking / $maxCount) * 100 }}%; height: 6px;" aria-valuenow="{{ $countTracking }}" aria-valuemin="0" aria-valuemax="{{ $maxCount }}"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4 mt-4 overflow-hidden">
    <div class="card-header bg-white border-bottom py-4 px-4">
        <h6 class="text-uppercase text-primary text-xs font-weight-bolder mb-2 mb-lg-1 tracking-wide" style="letter-spacing: 0.06em;">Ringkasan pesanan</h6>
        <p class="text-sm text-muted mb-0 lh-base">Jumlah order berdasarkan tanggal pemesanan untuk hari, minggu, bulan, dan tahun berjalan.</p>
    </div>
    <div class="card-body p-4 bg-light">
        <div class="row g-3">
            @foreach ($orderOverviewCards as $card)
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="card h-100 border-0 shadow-sm mb-0 dashboard-overview-mini">
                        <div class="card-body p-3 p-md-4">
                            <div class="d-flex align-items-center justify-content-between gap-3">
                                <div class="flex-grow-1 min-w-0">
                                    <p class="text-xxs text-uppercase font-weight-bold text-muted mb-1" style="letter-spacing: 0.04em;">{{ $card['label'] }}</p>
                                    <p class="text-sm text-dark mb-2 lh-sm">{{ $card['subtitle'] }}</p>
                                    <p class="fs-2 font-weight-bolder text-dark mb-2 lh-1 mb-lg-3">{{ $card['count'] }}</p>
                                    <p class="text-xs text-muted mb-0 lh-sm text-break">{{ $card['hint'] }}</p>
                                </div>
                                <div class="flex-shrink-0 align-self-center">
                                    <div class="icon icon-shape icon-md bg-gradient-{{ $card['gradient'] }} shadow text-center border-radius-lg mb-0">
                                        <i class="ni {{ $card['icon'] }} text-white" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

@push('styles')
<style>
    .dashboard-overview-mini {
        border-radius: 0.75rem;
        transition: box-shadow 0.2s ease;
    }
    .dashboard-overview-mini:hover {
        box-shadow: 0 0.25rem 1rem rgba(0, 0, 0, 0.06) !important;
    }
    .dashboard-overview-mini .icon-shape.icon-md {
        width: 3rem;
        height: 3rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .dashboard-overview-mini .icon-shape .ni {
        font-size: 1.25rem;
        line-height: 1;
    }
</style>
@endpush

<div class="row">
    <div class="col-lg-7 col-12 mb-4">
        <div class="card h-100">
            <div class="card-header pb-0 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h6 class="mb-0">Pesanan terbaru</h6>
                    <p class="text-sm text-muted mb-0">Nama client, status, tanggal pemesanan</p>
                </div>
                <a href="{{ route('tracking.index') }}" class="btn btn-sm btn-outline-primary mb-0">Kelola tracking</a>
            </div>
            <div class="card-body px-0 pt-0">
                <div class="table-responsive">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">#</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama client</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 pe-4">Tanggal pemesanan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($latestOrders as $order)
                                <tr>
                                    <td class="text-sm ps-4">{{ $loop->iteration }}</td>
                                    <td class="text-sm font-weight-bold">{{ $order->nama_client }}</td>
                                    <td><span class="badge {{ $badgeForStatus($order->status) }}">{{ $order->status }}</span></td>
                                    <td class="text-sm pe-4">{{ $formatOrderDate($order->tanggal_pemesanan) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-sm text-center text-muted py-4">Belum ada pesanan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5 col-12 mb-4">
        <div class="card h-100">
            <div class="card-header pb-0">
                <h6 class="mb-0">Top client</h6>
                <p class="text-sm text-muted mb-0">Berdasarkan jumlah pesanan (tracking)</p>
            </div>
            <div class="card-body px-0 pt-0">
                <div class="table-responsive">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">#</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama client</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end pe-4">Pesanan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($topClients as $row)
                                <tr>
                                    <td class="text-sm ps-4">{{ $loop->iteration }}</td>
                                    <td class="text-sm font-weight-bold">{{ $row->nama_client }}</td>
                                    <td class="text-sm text-end pe-4"><span class="badge bg-gradient-primary">{{ $row->total_orders }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-sm text-center text-muted py-4">Belum ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
