<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tracking;
use App\Models\Client;
use App\Models\Barang;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TrackingCotroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tracking = Tracking::all();
        return view('home.tracking.index', compact('tracking'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = Client::orderBy('nama_client')->get();
        $barangs = Barang::orderBy('nama_barang')->get();

        return view('home.tracking.create', compact('clients', 'barangs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $barangIds = $request->input('barang_ids', []);
        $jumlahs = $request->input('jumlahs', []);
        $maxItems = max(count($barangIds), count($jumlahs));
        $items = [];

        for ($i = 0; $i < $maxItems; $i++) {
            $barangId = $barangIds[$i] ?? null;
            $jumlah = $jumlahs[$i] ?? null;

            if (! filled($barangId) && ! filled($jumlah)) {
                continue;
            }

            $items[] = [
                'barang_id' => $barangId,
                'jumlah' => $jumlah,
            ];
        }

        $request->merge([
            'barang_ids' => collect($items)->pluck('barang_id')->all(),
            'jumlahs' => collect($items)->pluck('jumlah')->all(),
        ]);

        $request->validate(
            [
                'client_id' => 'required|exists:clients,id',
                'barang_ids' => 'required|array|min:1',
                'barang_ids.*' => 'exists:barangs,id',
                'tanggal_pemesanan' => 'required',
                'jumlahs' => 'required|array|min:1',
                'jumlahs.*' => 'required|integer|min:1',
                'status' => 'required|in:pengemasan,pengiriman,selesai',
            ]
        );

        $client = Client::findOrFail($request->client_id);
        $items = collect($request->barang_ids)->map(function ($barangId, $index) use ($request) {
            return [
                'barang_id' => (int) $barangId,
                'jumlah' => (int) $request->jumlahs[$index],
            ];
        })->values();

        $barangs = Barang::whereIn('id', $items->pluck('barang_id')->all())->get()->keyBy('id');

        foreach ($items as $item) {
            $barang = $barangs->get($item['barang_id']);
            if (! $barang || $barang->stok < $item['jumlah']) {
                $namaBarang = $barang?->nama_barang ?? 'yang dipilih';
                return redirect()->back()->withInput()->withErrors([
                    'jumlahs' => "Stok barang {$namaBarang} tidak mencukupi.",
                ]);
            }
        }

        DB::transaction(function () use ($request, $client, $barangs, $items) {
            foreach ($items as $item) {
                $barang = $barangs->get($item['barang_id']);
                $barang->decrement('stok', $item['jumlah']);

                Tracking::create([
                    'client_id' => $client->id,
                    'nama_client' => $client->nama_client,
                    'nama_barang' => $barang->nama_barang,
                    'tanggal_pemesanan' => $request->tanggal_pemesanan,
                    'jumlah' => $item['jumlah'],
                    'status' => $request->status,
                ]);
            }
        });

        $totalBarangDipilih = $items->count();
        return redirect()->route('tracking.index')->with('success', "Data berhasil ditambah untuk {$totalBarangDipilih} barang.");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tracking = Tracking::findOrFail($id);
        $clients = Client::orderBy('nama_client')->get();
        $barangs = Barang::orderBy('nama_barang')->get();
        $selectedClientId = old('client_id', $tracking->client_id ?? Client::where('nama_client', $tracking->nama_client)->value('id'));
        $selectedBarangId = old('barang_id', Barang::where('nama_barang', $tracking->nama_barang)->value('id'));

        return view('home.tracking.edit', compact('tracking', 'clients', 'barangs', 'selectedClientId', 'selectedBarangId'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(
            [
                'client_id' => 'required|exists:clients,id',
                'barang_id' => 'required|exists:barangs,id',
                'tanggal_pemesanan' => 'required',
                'jumlah' => 'required|integer|min:1',
                'status' => 'required|in:pengemasan,pengiriman,selesai',
            ]
        );

        $client = Client::findOrFail($request->client_id);
        $tracking = Tracking::findOrFail($id);

        DB::transaction(function () use ($request, $client, $tracking) {
            // Restore stok barang lama terlebih dahulu.
            $oldBarang = Barang::where('nama_barang', $tracking->nama_barang)->firstOrFail();
            $oldBarang->increment('stok', (int) $tracking->jumlah);

            $newBarang = Barang::findOrFail($request->barang_id);
            $newJumlah = (int) $request->jumlah;

            if ($newBarang->stok < $newJumlah) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'jumlah' => 'Stok barang tidak mencukupi.',
                ]);
            }

            $newBarang->decrement('stok', $newJumlah);

            $tracking->update([
                'client_id' => $client->id,
                'nama_client' => $client->nama_client,
                'nama_barang' => $newBarang->nama_barang,
                'tanggal_pemesanan' => $request->tanggal_pemesanan,
                'jumlah' => $newJumlah,
                'status' => $request->status,
            ]);
        });

        return redirect()->route('tracking.index')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Update only status from the tracking index dropdown.
     */
    public function updateStatus(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required|in:pengemasan,pengiriman,selesai',
        ]);

        $tracking = Tracking::findOrFail($id);
        $tracking->update(['status' => $request->status]);

        return redirect()->route('tracking.index')->with('success', 'Status berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tracking = Tracking::findOrFail($id);

        DB::transaction(function () use ($tracking) {
            $barang = Barang::where('nama_barang', $tracking->nama_barang)->firstOrFail();
            $barang->increment('stok', (int) $tracking->jumlah);

            foreach ($tracking->received_photos ?? [] as $path) {
                Storage::disk('public')->delete($path);
            }

            $tracking->delete();
        });

        return redirect()->route('tracking.index')->with('success', 'Data berhasil dihapus');
    }

    /**
     * Bukti penerimaan dari client (foto + catatan).
     */
    public function showReceipt(string $id)
    {
        $tracking = Tracking::findOrFail($id);
        if (! $tracking->hasReceiptDocumentation()) {
            return redirect()->route('tracking.index')
                ->with('error', 'Belum ada dokumentasi penerimaan untuk pesanan ini.');
        }

        return view('home.tracking.receipt', compact('tracking'));
    }
}
