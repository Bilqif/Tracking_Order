@extends('layouts.master')
@section('content')

<div class="row">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Profil operator</h4>
                <h6 class="card-subtitle text-muted">Akun yang sedang digunakan untuk mengelola sistem</h6>
                <hr>
                <p class="mb-3">
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Kembali ke dashboard</a>
                </p>
                <dl class="row mb-0">
                    <dt class="col-sm-4">Nama</dt>
                    <dd class="col-sm-8">{{ $user->name }}</dd>
                    <dt class="col-sm-4">Email</dt>
                    <dd class="col-sm-8">{{ $user->email }}</dd>
                    <dt class="col-sm-4">Terdaftar</dt>
                    <dd class="col-sm-8">{{ $user->created_at?->format('d/m/Y H:i') ?? '—' }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>

@endsection
