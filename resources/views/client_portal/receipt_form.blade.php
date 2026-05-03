@extends('layouts.client_portal')

@section('title', 'Konfirmasi penerimaan')
@section('page_title', 'Bukti penerimaan')
@section('page_heading', 'Dokumentasi barang diterima')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <p class="text-sm text-muted mb-3">
            Unggah foto dan/atau tuliskan catatan sebagai bukti bahwa barang telah Anda terima. Data ini akan terlihat oleh operator.
        </p>
        <dl class="row text-sm mb-4 small">
            <dt class="col-sm-3 text-muted">Barang</dt>
            <dd class="col-sm-9 font-weight-bold">{{ $tracking->nama_barang }}</dd>
            <dt class="col-sm-3 text-muted">Jumlah</dt>
            <dd class="col-sm-9">{{ $tracking->jumlah }}</dd>
            <dt class="col-sm-3 text-muted">Tanggal pesan</dt>
            <dd class="col-sm-9">{{ $tracking->tanggal_pemesanan }}</dd>
            <dt class="col-sm-3 text-muted">Status</dt>
            <dd class="col-sm-9"><span class="badge bg-gradient-primary">{{ $tracking->status }}</span></dd>
        </dl>

        <form action="{{ route('portal.tracking.receipt.store', $tracking) }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="received_note">Catatan penerimaan</label>
                <textarea class="form-control @error('received_note') is-invalid @enderror" name="received_note" id="received_note" rows="4"
                    placeholder="Contoh: Barang diterima dalam kondisi baik di depan rumah.">{{ old('received_note', $tracking->received_note) }}</textarea>
                @error('received_note')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="photos">Foto bukti (opsional jika catatan sudah cukup)</label>
                <input type="file" class="form-control @error('photos') is-invalid @enderror @error('photos.*') is-invalid @enderror" name="photos[]" id="photos" accept="image/jpeg,image/png,image/webp,image/gif" multiple>
                <p class="text-xs text-muted mt-1 mb-0">Maksimal 5 file, tiap file maks. 5 MB (JPG, PNG, WebP, GIF). Mengunggah foto baru akan mengganti foto sebelumnya.</p>
                @error('photos')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
                @error('photos.*')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            @if (!empty($tracking->received_photos))
                <p class="text-sm font-weight-bold mb-2">Foto saat ini</p>
                <div class="row g-2 mb-4">
                    @foreach ($tracking->received_photos as $path)
                        <div class="col-6 col-md-4 col-lg-3">
                            <a href="{{ asset('storage/'.$path) }}" target="_blank" rel="noopener">
                                <img src="{{ asset('storage/'.$path) }}" alt="Bukti" class="img-fluid rounded border" style="max-height: 140px; object-fit: cover; width: 100%;">
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn bg-gradient-success mb-0">Kirim ke operator</button>
                <a href="{{ route('portal.dashboard') }}" class="btn btn-outline-secondary mb-0">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
