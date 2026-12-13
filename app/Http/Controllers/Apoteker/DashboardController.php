<?php

namespace App\Http\Controllers\Apoteker;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\Prescription;
use Illuminate\Support\Facades\DB; // <--- TAMBAHAN: Import DB

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'resep_pending' => Prescription::where('status','pending')->count(),
            'resep_disiapkan' => Prescription::where('status','disiapkan')->count(),
            'stok_menipis' => Medicine::whereColumn('stok', '<=', 'stok_minimum')->where('stok', '>', 0)->count(),
            'obat_habis' => Medicine::where('stok',0)->count(),
            'obat_expired' => Medicine::where('expired_date','<', now())->count(),
            'obat_expiring_soon' => Medicine::whereBetween('expired_date',[now(), now()->addDays(30)])->count(), // <--- PERBAIKAN: addDays
        ];

        // resep terbaru pending
        $resepPending = Prescription::with(['medicalRecord.patient','medicalRecord.doctor.user','items.medicine'])
                                    ->where('status','pending')
                                    ->latest()
                                    ->limit(5)
                                    ->get();

        // obat stok menipis
        $stokMenipis = Medicine::whereColumn('stok', '<=', 'stok_minimum')
                    ->orderBy('stok')
                    ->limit(10)
                    ->get();
        
        // obat expired/ expiring soon (10 teratas)
        $obatExpired = Medicine::where('expired_date','<=', now()->addDays(60))
                    ->orderBy('expired_date')
                    ->limit(10)
                    ->get();

        // Chart resep 7 hari
        $resepRaw = Prescription::whereBetween('created_at', [now()->subDays(6)->startOfDay(), now()])
            ->select(DB::raw('DATE(created_at) as tanggal'), DB::raw('COUNT(*) as total'))
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal')
            ->toArray();

        $chartResep = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $chartResep[] = [
                'label' => now()->subDays($i)->format('d M'),
                'total' => $resepRaw[$date] ?? 0,
            ];
        }

        // Saya tambahkan 'stokMenipis' dan 'chartResep' ke compact agar bisa dipakai di Blade
        return view('apoteker.dashboard', compact('stats','resepPending','obatExpired', 'stokMenipis', 'chartResep'));
    }
}