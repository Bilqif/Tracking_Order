@extends('layouts.master')
@section('content')


<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Halaman Edit Data Client</h4>
                <h6 class="card-subtitle"></h6>
                <div class="table-responsive">
                    <div class="card-body">
    <form action="{{ route('client.update', $client->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="" class="form-label">Nama Client</label>
            <input type="text" class="form-control" name="nama_client" id=""
                aria-describedby="helpId" placeholder="" value="{{ old('nama_client', $client->nama_client) }}" />
        </div>
        @error('nama_client')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <div class="mb-3">
            <label for="" class="form-label">Alamat</label>
            <input type="text" class="form-control" name="alamat" id=""
                aria-describedby="helpId" placeholder="" value="{{ old('alamat', $client->alamat) }}" />
        </div>
        @error('alamat')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <div class="mb-3">
            <label for="email" class="form-label">Email (portal client)</label>
            <input type="email" class="form-control" name="email" id="email" value="{{ old('email', $client->email) }}" />
        </div>
        @error('email')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <div class="mb-3">
            <label for="password" class="form-label">Password baru (kosongkan jika tidak diubah)</label>
            <input type="password" class="form-control" name="password" id="password" autocomplete="new-password" />
        </div>
        @error('password')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-warning" href="{{ route('client.index') }}">Kembali ke Halaman Client</a>
    </form>
</div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection