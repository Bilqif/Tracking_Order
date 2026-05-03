@extends('layouts.client_portal')

@section('title', 'Profil')
@section('page_title', 'Profil')
@section('page_heading', 'Data akun')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header pb-0">
                <h6 class="mb-0">Profil saya</h6>
                <p class="text-sm text-muted mb-0">Informasi akun portal client</p>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-sm text-muted">Nama</dt>
                    <dd class="col-sm-8 text-sm font-weight-bold">{{ $client->nama_client }}</dd>
                    <dt class="col-sm-4 text-sm text-muted">Email</dt>
                    <dd class="col-sm-8 text-sm">{{ $client->email }}</dd>
                    <dt class="col-sm-4 text-sm text-muted">Alamat</dt>
                    <dd class="col-sm-8 text-sm">{{ $client->alamat }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
