<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Tracking;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ClientPortalController extends Controller
{
    /** @return Builder<Tracking> */
    protected function trackingsQueryForClient(Client $client): Builder
    {
        return Tracking::query()
            ->where(function ($q) use ($client) {
                $q->where('client_id', $client->id)
                    ->orWhere(function ($q2) use ($client) {
                        $q2->whereNull('client_id')
                            ->where('nama_client', $client->nama_client);
                    });
            })
            ->orderByDesc('tanggal_pemesanan')
            ->orderByDesc('id');
    }
    public function showLogin()
    {
        if (Auth::guard('client')->check()) {
            return redirect()->route('portal.dashboard');
        }

        return view('client_portal.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('client')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('portal.dashboard'))->with('success', 'Login berhasil');
        }

        return back()->withInput($request->only('email'))->with('error', 'Email atau password salah.');
    }

    public function logout(Request $request)
    {
        Auth::guard('client')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('portal.login')->with('success', 'Anda berhasil logout');
    }

    public function dashboard()
    {
        $client = Auth::guard('client')->user();
        $trackings = $this->trackingsQueryForClient($client)->get();
        $counts = $this->statusCounts($trackings);

        return view('client_portal.dashboard', compact('client', 'trackings', 'counts'));
    }

    /**
     * Data tracking terbaru untuk sinkronisasi dashboard (polling).
     */
    public function trackingsData()
    {
        $client = Auth::guard('client')->user();
        $trackings = $this->trackingsQueryForClient($client)->get([
            'id', 'nama_barang', 'tanggal_pemesanan', 'jumlah', 'status',
            'received_submitted_at',
        ]);
        $counts = $this->statusCounts($trackings);

        $trackingsPayload = $trackings->map(function (Tracking $t) {
            return [
                'id' => $t->id,
                'nama_barang' => $t->nama_barang,
                'tanggal_pemesanan' => $t->tanggal_pemesanan,
                'jumlah' => $t->jumlah,
                'status' => $t->status,
                'can_receipt' => in_array($t->status, ['pengiriman', 'selesai'], true),
                'has_receipt' => $t->received_submitted_at !== null,
            ];
        });

        return response()->json([
            'counts' => $counts,
            'trackings' => $trackingsPayload,
        ]);
    }

    /**
     * @param  \Illuminate\Support\Collection<int, Tracking>  $trackings
     * @return array{total: int, pengemasan: int, pengiriman: int, selesai: int}
     */
    protected function statusCounts($trackings): array
    {
        return [
            'total' => $trackings->count(),
            'pengemasan' => $trackings->where('status', 'pengemasan')->count(),
            'pengiriman' => $trackings->where('status', 'pengiriman')->count(),
            'selesai' => $trackings->where('status', 'selesai')->count(),
        ];
    }

    public function profil()
    {
        $client = Auth::guard('client')->user();

        return view('client_portal.profil', compact('client'));
    }

    protected function clientOwnsTracking(Client $client, Tracking $tracking): bool
    {
        if ((int) $tracking->client_id === (int) $client->id) {
            return true;
        }

        return $tracking->client_id === null && $tracking->nama_client === $client->nama_client;
    }

    protected function clientCanSubmitReceipt(Tracking $tracking): bool
    {
        return in_array($tracking->status, ['pengiriman', 'selesai'], true);
    }

    public function receiptForm(Tracking $tracking)
    {
        $client = Auth::guard('client')->user();
        if (! $this->clientOwnsTracking($client, $tracking)) {
            abort(404);
        }
        if (! $this->clientCanSubmitReceipt($tracking)) {
            return redirect()->route('portal.dashboard')
                ->with('error', 'Konfirmasi penerimaan hanya tersedia saat status pengiriman atau selesai.');
        }

        return view('client_portal.receipt_form', compact('client', 'tracking'));
    }

    public function receiptStore(Request $request, Tracking $tracking)
    {
        $client = Auth::guard('client')->user();
        if (! $this->clientOwnsTracking($client, $tracking)) {
            abort(404);
        }
        if (! $this->clientCanSubmitReceipt($tracking)) {
            return redirect()->route('portal.dashboard')
                ->with('error', 'Tidak dapat mengunggah bukti untuk status pesanan ini.');
        }

        $request->validate([
            'received_note' => 'nullable|string|max:2000',
            'photos' => 'nullable|array|max:5',
            'photos.*' => 'image|mimes:jpeg,jpg,png,webp,gif|max:5120',
        ]);

        $existingPhotos = $tracking->received_photos ?? [];
        $uploaded = $request->file('photos', []);
        $hasNewPhotos = is_array($uploaded) && count(array_filter($uploaded)) > 0;
        $note = trim($request->input('received_note', ''));

        if ($note === '' && ! $hasNewPhotos && $existingPhotos === []) {
            return back()->withInput()->with('error', 'Berikan catatan atau unggah minimal satu foto sebagai bukti penerimaan.');
        }

        $paths = $existingPhotos;
        if ($hasNewPhotos) {
            foreach ($paths as $old) {
                Storage::disk('public')->delete($old);
            }
            $paths = [];
            foreach ($uploaded as $file) {
                if ($file && $file->isValid()) {
                    $paths[] = $file->store("receipts/{$tracking->id}", 'public');
                }
            }
        }

        $tracking->update([
            'received_note' => $note !== '' ? $note : null,
            'received_photos' => $paths,
            'received_submitted_at' => now(),
        ]);

        return redirect()->route('portal.dashboard')
            ->with('success', 'Bukti penerimaan berhasil dikirim ke operator.');
    }
}
