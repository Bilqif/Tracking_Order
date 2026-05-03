@extends('layouts.master')
@section('content')


<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Data User</h4>
                <h6 class="card-subtitle"></h6>
                <div class="table-responsive">
                    <h3>
                        <a class="btn btn-primary" href="{{ route ('user.create') }}">Tambah Data User</a>
                    </h3>
                    <table id="file_export" class="table table-striped table-bordered display">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($user as $u)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $u->name }}</td>
                                <td>{{ $u->email }}</td>
                                <td>
                                    <a class="btn btn-warning" href="{{ route('user.edit', $u->id) }}">Edit</a>
                                    <a class="btn btn-danger js-swal-delete"
                                    href="{{ route('user.destroy', $u->id) }}"
                                    data-swal-text="Yakin ingin menghapus user ini?">Hapus</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection