@extends('layouts.master')
@section('content')


<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Contoh Table</h4>
                <h6 class="card-subtitle">Keterangan table</h6>
                <div class="table-responsive">
                    <div class="card-body">
    <form action="{{ route('tracking.update', $tracking->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="client_id" class="form-label">Nama Client</label>
            <select class="form-control" name="client_id" id="client_id">
                <option value="">-- Pilih client --</option>
                @foreach ($clients as $c)
                    <option value="{{ $c->id }}" @selected(old('client_id', $selectedClientId) == $c->id)>{{ $c->nama_client }}</option>
                @endforeach
            </select>
        </div>
        @error('client_id')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <div class="mb-3">
            <label for="barang_id" class="form-label">Nama Barang</label>
            <select class="form-control" name="barang_id" id="barang_id">
                <option value="">-- Pilih barang --</option>
                @foreach ($barangs as $b)
                    <option value="{{ $b->id }}" @selected(old('barang_id', $selectedBarangId) == $b->id)>{{ $b->nama_barang }}</option>
                @endforeach
            </select>
        </div>
        @error('barang_id')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <div class="mb-3">
            <label for="tanggal_pemesanan" class="form-label">Tanggal Pemesanan</label>
            <input type="date" class="form-control" name="tanggal_pemesanan" id="tanggal_pemesanan"
                aria-describedby="helpId" placeholder="" value="{{ old('tanggal_pemesanan', $tracking->tanggal_pemesanan) }}" />
        </div>
        @error('tanggal_pemesanan')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah Barang</label>
            <input type="number" class="form-control" name="jumlah" id="jumlah" min="1"
                aria-describedby="helpId" placeholder="" value="{{ old('jumlah', $tracking->jumlah) }}" />
        </div>
        @error('jumlah')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-control" name="status" id="status">
                <option value="">-- Pilih status --</option>
                <option value="pengemasan" @selected(old('status', $tracking->status) === 'pengemasan')>Pengemasan</option>
                <option value="pengiriman" @selected(old('status', $tracking->status) === 'pengiriman')>Pengiriman</option>
                <option value="selesai" @selected(old('status', $tracking->status) === 'selesai')>Selesai</option>
            </select>
        </div>
        @error('status')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-warning" href="{{ route('tracking.index') }}">Kembali ke Halaman Tracking</a>
    </form>
</div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection