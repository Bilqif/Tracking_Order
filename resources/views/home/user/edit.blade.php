@extends('layouts.master')
@section('content')


<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Halaman Edit Data User</h4>
                <h6 class="card-subtitle"></h6>
                <div class="table-responsive">
                    <div class="card-body">
    <form action="{{ route('user.update', $user->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="" class="form-label">Name</label>
            <input type="text" class="form-control" name="name" id=""
                aria-describedby="helpId" placeholder="" value="{{ $user->name }}" />
        </div>
        @error('name')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <div class="mb-3">
            <label for="" class="form-label">Email</label>
            <input type="text" class="form-control" name="email" id=""
                aria-describedby="helpId" placeholder="" value="{{ $user->email }}" />
        </div>
        @error('email')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <div class="mb-3">
            <label for="" class="form-label">Password</label>
            <input type="password" class="form-control" name="password" id=""
                aria-describedby="helpId" placeholder="" />
        </div>
        @error('password')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-warning" href="{{ route('user.index') }}">Kembali ke Halaman User</a>
    </form>
</div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection