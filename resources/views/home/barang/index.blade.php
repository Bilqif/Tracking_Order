@extends('layouts.master')
@section('content')


<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Data Barang</h4>
                <h6 class="card-subtitle"></h6>
                <div class="table-responsive">
                    <h3>
                        <a class="btn btn-primary" href="{{ route ('barang.create') }}">Tambah Data Barang</a>
                    </h3>
                    <table id="file_export" class="table table-striped table-bordered display">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Nama Barang</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($barang as $b)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $b->nama_barang }}</td>
                                <td>{{ $b->harga }}</td>
                                <td>{{ $b->stok }}</td>
                                <td>
                                    <a class="btn btn-warning" href="{{ route('barang.edit', $b->id) }}">Edit</a>
                                    <a class="btn btn-danger js-swal-delete"
                                    href="{{ route('barang.destroy', $b->id) }}"
                                    data-swal-text="Yakin ingin menghapus barang ini?">Hapus</a>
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