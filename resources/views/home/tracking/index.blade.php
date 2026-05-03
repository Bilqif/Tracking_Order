@extends('layouts.master')
@section('content')


<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Data Tracking</h4>
                <h6 class="card-subtitle"></h6>
                <div class="table-responsive">
                    <h3>
                        <a class="btn btn-primary" href="{{ route ('tracking.create') }}">Tambah Data Tracking</a>
                    </h3>
                    <table id="file_export" class="table table-striped table-bordered display">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Nama Client</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Tanggal Pemesanan</th>
                                <th>Status</th>
                                <th>Bukti client</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tracking as $t)
                            <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $t->nama_client }}</td>
                            <td>{{ $t->nama_barang }}</td>
                            <td>{{ $t->jumlah }}</td>
                            <td>{{ $t->tanggal_pemesanan }}</td>
                            <td>{{ $t->status }}</td>
                            <td>
                                @if ($t->hasReceiptDocumentation())
                                    <a class="btn btn-sm btn-info mb-0" href="{{ route('tracking.receipt', $t->id) }}">Lihat bukti</a>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('tracking.updateStatus', $t->id) }}" method="POST" class="m-0">
                                    @csrf
                                    <select name="status" class="form-control form-control-sm" style="min-width: 9rem;"
                                        onchange="this.form.submit()">
                                        <option value="pengemasan" @selected($t->status === 'pengemasan')>Pengemasan</option>
                                        <option value="pengiriman" @selected($t->status === 'pengiriman')>Pengiriman</option>
                                        <option value="selesai" @selected($t->status === 'selesai')>Selesai</option>
                                    </select>
                                </form>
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