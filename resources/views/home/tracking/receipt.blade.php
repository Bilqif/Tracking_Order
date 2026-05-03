@extends('layouts.master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="mb-0">Bukti penerimaan — client</h5>
                    <p class="text-sm text-muted mb-0">{{ $tracking->nama_client }} · {{ $tracking->nama_barang }} · {{ $tracking->tanggal_pemesanan }}</p>
                </div>
                <a href="{{ route('tracking.index') }}" class="btn btn-sm btn-outline-secondary mb-0">Kembali ke tracking</a>
            </div>
            <div class="card-body">
                @if ($tracking->received_submitted_at)
                    <p class="text-sm text-muted mb-3">
                        Diterima client pada <strong>{{ $tracking->received_submitted_at->timezone(config('app.timezone'))->format('d M Y, H:i') }}</strong>
                    </p>
                @endif

                @if (filled($tracking->received_note))
                    <h6 class="text-sm text-uppercase text-muted font-weight-bold">Catatan</h6>
                    <p class="text-sm mb-4" style="white-space: pre-wrap;">{{ $tracking->received_note }}</p>
                @else
                    <p class="text-sm text-muted mb-4">Tidak ada catatan.</p>
                @endif

                @if (!empty($tracking->received_photos))
                    <h6 class="text-sm text-uppercase text-muted font-weight-bold mb-3">Foto</h6>
                    <div class="row g-3">
                        @foreach ($tracking->received_photos as $path)
                            <div class="col-md-4 col-sm-6">
                                <a href="{{ asset('storage/'.$path) }}" target="_blank" rel="noopener" class="d-block">
                                    <img src="{{ asset('storage/'.$path) }}" alt="Bukti penerimaan" class="img-fluid rounded border shadow-sm w-100" style="max-height: 280px; object-fit: contain; background: #f8f9fa;">
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-muted mb-0">Tidak ada foto diunggah.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
