<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;
use App\Models\Registration;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $doctor = auth()->user()->doctor;
        if(!$doctor) abort(403, 'Akun dokter tidak ditemukan.');

        $today = today();

        // Antrian hari ini
        $todayRegistrations = Registration::where('doctor_id', $doctor->id)
                        ->whereDate('tanggal_kunjungan', $today)
                        ->with(['patient','poliklinik'])
                        ->get();
        
        $stats = [
            'total_hari_ini' => $todayRegistrations->count(),
            // PERBAIKAN: pakai 's' ($todayRegistrations)
            'menunggu' => $todayRegistrations->where('status','menunggu')->count(),
            'dipanggil' => $todayRegistrations->where('status','dipanggil')->count(),
            'diperiksa' => $todayRegistrations->where('status','diperiksa')->count(),
            'selesai' => $todayRegistrations->where('status','selesai')->count(),
        ];

        // Antrian aktif
        $antrian = $todayRegistrations
            ->whereIn('status',['menunggu','dipanggil','diperiksa'])
            ->sortBy('antrian_number')
            ->take(10);

        // Pasien terakhir yang diperiksa
        $recentPatients = Registration::where('doctor_id', $doctor->id)
                    ->where('status','selesai')
                    ->with(['patient','poliklinik'])
                    ->latest()
                    ->limit(5)
                    ->get();

        // Statistik bulan ini
        $statsBulanIni  = [
            'total_pasien' => Registration::where('doctor_id', $doctor->id)
            ->whereMonth('tanggal_kunjungan', now()->month)
            ->whereYear('tanggal_kunjungan', now()->year)
            ->count(),

            'total_selesai' => Registration::where('doctor_id', $doctor->id)
                ->where('status','selesai')
                ->whereMonth('tanggal_kunjungan', now()->month)
                ->count(),
        ];

        // Chart kunjungan 7 hari
        $kunjunganRaw = Registration::where('doctor_id', $doctor->id)
            // PERBAIKAN: subDay -> subDays
            ->whereBetween('tanggal_kunjungan', [now()->subDays(6), now()])
            // PERBAIKAN: typo tanggal_kunjugan -> tanggal_kunjungan
            ->select(DB::raw('DATE(tanggal_kunjungan) as tanggal'), DB::raw('COUNT(*) as total'))
            ->groupBy('tanggal')
            ->pluck('total','tanggal')
            ->toArray();

        $chartKunjungan = [];
        for($i = 6; $i >= 0; $i--){
            $date = now()->subDays($i)->toDateString();
            $chartKunjungan[] = [
                'label' => now()->subDays($i)->format('d M'),
                'total' => $kunjunganRaw[$date] ?? 0,
            ];
        }

    
        return view('dokter.dashboard', compact('doctor','stats','antrian','recentPatients',
        'statsBulanIni','chartKunjungan'));
    }
}