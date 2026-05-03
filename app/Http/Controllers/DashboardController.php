<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Client;
use App\Models\Tracking;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        $startWeek = $today->copy()->startOfWeek();
        $endWeek = $today->copy()->endOfWeek();
        $startMonth = $today->copy()->startOfMonth();
        $endMonth = $today->copy()->endOfMonth();
        $startYear = $today->copy()->startOfYear();
        $endYear = $today->copy()->endOfYear();

        $fmtRange = static fn (Carbon $a, Carbon $b): string => $a->format('j M').' – '.$b->format('j M Y');

        $orderOverviewCards = [
            [
                'label' => 'Per hari',
                'subtitle' => 'Pesanan hari ini',
                'hint' => $today->format('j M Y'),
                'count' => Tracking::whereDate('tanggal_pemesanan', $today)->count(),
                'icon' => 'ni-calendar-grid-58',
                'gradient' => 'info',
            ],
            [
                'label' => 'Per minggu',
                'subtitle' => 'Pesanan minggu ini',
                'hint' => $fmtRange($startWeek, $endWeek),
                'count' => Tracking::whereBetween('tanggal_pemesanan', [
                    $startWeek->format('Y-m-d'),
                    $endWeek->format('Y-m-d'),
                ])->count(),
                'icon' => 'ni-time-alarm',
                'gradient' => 'primary',
            ],
            [
                'label' => 'Per bulan',
                'subtitle' => 'Pesanan bulan ini',
                'hint' => $fmtRange($startMonth, $endMonth),
                'count' => Tracking::query()
                    ->whereYear('tanggal_pemesanan', $today->year)
                    ->whereMonth('tanggal_pemesanan', $today->month)
                    ->count(),
                'icon' => 'ni-chart-bar-32',
                'gradient' => 'warning',
            ],
            [
                'label' => 'Per tahun',
                'subtitle' => 'Pesanan tahun ini',
                'hint' => $fmtRange($startYear, $endYear),
                'count' => Tracking::whereYear('tanggal_pemesanan', $today->year)->count(),
                'icon' => 'ni-world',
                'gradient' => 'success',
            ],
        ];

        $latestOrders = Tracking::query()
            ->orderByDesc('tanggal_pemesanan')
            ->orderByDesc('id')
            ->limit(10)
            ->get(['nama_client', 'status', 'tanggal_pemesanan']);

        $topClients = Tracking::query()
            ->selectRaw('nama_client, COUNT(*) as total_orders')
            ->groupBy('nama_client')
            ->orderByDesc('total_orders')
            ->limit(8)
            ->get();

        $countUser = User::count();
        $countBarang = Barang::count();
        $countClient = Client::count();
        $countTracking = Tracking::count();
        $maxCount = max($countUser, $countBarang, $countClient, $countTracking, 1);

        return view('home.dashboard', compact(
            'countUser',
            'countBarang',
            'countClient',
            'countTracking',
            'maxCount',
            'orderOverviewCards',
            'latestOrders',
            'topClients'
        ));
    }
}
