<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();

        $stats = [
            'pending' => Payment::where('status', 'pending')->count(),
            'transaksi_hari_ini' => Payment::where('status', 'paid')->whereDate('tanggal_bayar', $today)->count(),
            'pendapatan_hari_ini' => Payment::where('status', 'paid')->whereDate('tanggal_bayar', $today)->sum('total'),
            'pendapatan_bulan_ini' => Payment::where('status', 'paid')
                ->whereMonth('tanggal_bayar', now()->month)
                ->whereYear('tanggal_bayar', now()->year)
                ->sum('total'),
        ];

        $pendingPayments = Payment::with(['patient','registration.doctor.user','registration.poliklinik'])
                            ->where('status','pendig')
                            ->latest()
                            ->limit(10)
                            ->get();
            $recentPaid = Payment::with(['patient'])
                        ->where('status','paid')
                        ->latest('tanggal_bayar')
                        ->limit(5)
                        ->get();
            // Tambahkan sebelum return view
$pendapatanRaw = Payment::where('status', 'paid')
    ->whereBetween('tanggal_bayar', [now()->subDays(6)->startOfDay(), now()])
    ->select(DB::raw('DATE(tanggal_bayar) as tanggal'), DB::raw('SUM(total) as total'))
    ->groupBy('tanggal')
    ->pluck('total', 'tanggal')
    ->toArray();

$chartPendapatan = [];
for ($i = 6; $i >= 0; $i--) {
    $date = now()->subDays($i)->toDateString();
    $chartPendapatan[] = [
        'label' => now()->subDays($i)->format('d M'),
        'total' => (float) ($pendapatanRaw[$date] ?? 0),
    ];
}


return view('kasir.dashboard', compact('stats', 'pendingPayments', 'recentPaid', 'chartPendapatan'));

           
}
}