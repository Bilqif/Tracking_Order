@extends('layouts.master')
@section('content')


<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Halaman Tambah Data Tracking</h4>
                <h6 class="card-subtitle"></h6>
                <div class="table-responsive">
                    <div class="card-body">
    <form action="{{ route('tracking.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="client_id" class="form-label">Nama Client</label>
            <select class="form-control" name="client_id" id="client_id">
                <option value="">-- Pilih client --</option>
                @foreach ($clients as $c)
                    <option value="{{ $c->id }}" @selected(old('client_id') == $c->id)>{{ $c->nama_client }}</option>
                @endforeach
            </select>
        </div>
        @error('client_id')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        @php
            $oldBarangIds = old('barang_ids', ['']);
            $oldJumlahs = old('jumlahs', ['']);
            $maxRows = max(count($oldBarangIds), count($oldJumlahs), 1);
            $barangRows = [];

            for ($i = 0; $i < $maxRows; $i++) {
                $barangRows[] = [
                    'barang_id' => $oldBarangIds[$i] ?? '',
                    'jumlah' => $oldJumlahs[$i] ?? '',
                ];
            }

            $hasFilledRow = collect($barangRows)->contains(function ($row) {
                return filled($row['barang_id']) || filled($row['jumlah']);
            });

            if (! $hasFilledRow) {
                $barangRows = [['barang_id' => '', 'jumlah' => '']];
            }

            $lastRow = end($barangRows);
            if (filled($lastRow['barang_id']) || filled($lastRow['jumlah'])) {
                $barangRows[] = ['barang_id' => '', 'jumlah' => ''];
            }
        @endphp

        <div class="mb-3">
            <label class="form-label">Data Barang</label>
            <div id="barang-dropdown-wrapper">
                @foreach ($barangRows as $index => $row)
                    <div class="barang-select-item row mb-2">
                        <div class="col-md-8">
                            <select class="form-control barang-select" name="barang_ids[]" {{ $index === 0 ? 'id=barang_ids' : '' }}>
                                <option value="">-- Pilih barang --</option>
                                @foreach ($barangs as $b)
                                    <option value="{{ $b->id }}" @selected((string) $row['barang_id'] === (string) $b->id)>{{ $b->nama_barang }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mt-2 mt-md-0">
                            <input type="number" class="form-control jumlah-input" name="jumlahs[]" min="1" placeholder="Jumlah"
                                value="{{ $row['jumlah'] }}">
                        </div>
                    </div>
                @endforeach
            </div>
            <small class="text-muted">Saat barang atau jumlah pada baris terakhir diisi, baris baru akan muncul otomatis.</small>
        </div>
        @error('barang_ids')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
        @error('barang_ids.*')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
        @error('jumlahs')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
        @error('jumlahs.*')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <div class="mb-3">
            <label for="tanggal_pemesanan" class="form-label">Tanggal Pemesanan</label>
            <input type="date" class="form-control" name="tanggal_pemesanan" id="tanggal_pemesanan"
                aria-describedby="helpId" placeholder="" value="{{ old('tanggal_pemesanan') }}" />
        </div>
        @error('tanggal_pemesanan')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-control" name="status" id="status">
                <option value="">-- Pilih status --</option>
                <option value="pengemasan" @selected(old('status') === 'pengemasan')>Pengemasan</option>
                <option value="pengiriman" @selected(old('status') === 'pengiriman')>Pengiriman</option>
                <option value="selesai" @selected(old('status') === 'selesai')>Selesai</option>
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

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const wrapper = document.getElementById('barang-dropdown-wrapper');

        function createBarangDropdown() {
            const item = document.createElement('div');
            item.className = 'barang-select-item row mb-2';

            item.innerHTML = `
                <div class="col-md-8">
                    <select class="form-control barang-select" name="barang_ids[]">
                        <option value="">-- Pilih barang --</option>
                        @foreach ($barangs as $b)
                            <option value="{{ $b->id }}">{{ $b->nama_barang }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mt-2 mt-md-0">
                    <input type="number" class="form-control jumlah-input" name="jumlahs[]" min="1" placeholder="Jumlah">
                </div>
            `;

            wrapper.appendChild(item);
        }

        function ensureTrailingEmptyDropdown() {
            const rows = wrapper.querySelectorAll('.barang-select-item');
            if (!rows.length) {
                createBarangDropdown();
                return;
            }

            const lastRow = rows[rows.length - 1];
            const lastSelect = lastRow.querySelector('.barang-select');
            const lastJumlah = lastRow.querySelector('.jumlah-input');

            if (lastSelect.value !== '' || lastJumlah.value !== '') {
                createBarangDropdown();
            }
        }

        wrapper.addEventListener('input', function (event) {
            if (event.target.classList.contains('barang-select') || event.target.classList.contains('jumlah-input')) {
                ensureTrailingEmptyDropdown();
            }
        });

        ensureTrailingEmptyDropdown();
    });
</script>

@endsection