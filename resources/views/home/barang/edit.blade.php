@extends('layouts.master')
@section('content')


<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Halaman Edit Data Barang</h4>
                <h6 class="card-subtitle"></h6>
                <div class="table-responsive">
                    <div class="card-body">
    <form action="{{ route('barang.update', $barang->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="" class="form-label">Nama Barang</label>
            <input type="text" class="form-control" name="nama_barang" id=""
                aria-describedby="helpId" placeholder="" value="{{ $barang->nama_barang }}" />
        </div>
        @error('nama_barang')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <div class="mb-3">
            <label for="" class="form-label">Harga</label>
            <input type="number" class="form-control" name="harga" id=""
                aria-describedby="helpId" placeholder="" value="{{ $barang->harga }}" />
        </div>
        @error('harga')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <div class="mb-3">
            <label for="" class="form-label">Stok</label>
            <input type="number" class="form-control" name="stok" id=""
                aria-describedby="helpId" placeholder="" value="{{ $barang->stok }}" min="0" />
        </div>
        @error('stok')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-warning" href="{{ route('barang.index') }}">Kembali ke Halaman Barang</a>
    </form>
</div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection