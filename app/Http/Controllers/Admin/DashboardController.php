<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Registration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();

        // ============ STAT CARDS ============
        $stats = [
            'total_pasien'         => Patient::count(),
            'kunjungan_hari_ini'   => Registration::whereDate('tanggal_kunjungan', $today)->count(),
            'pendapatan_bulan_ini' => Payment::where('status', 'paid')
                ->whereMonth('tanggal_bayar', now()->month)
                ->whereYear('tanggal_bayar', now()->year)
                ->sum('total'),
            'pendapatan_hari_ini'  => Payment::where('status', 'paid')
                ->whereDate('tanggal_bayar', $today)
                ->sum('total'),
            'stok_menipis'         => Medicine::whereColumn('stok', '<=', 'stok_minimum')
                ->where('stok', '>', 0)->count(),
            'obat_expired'         => Medicine::where('expired_date', '<', now())->count(),
            'pembayaran_pending'   => Payment::where('status', 'pending')->count(),
            'total_dokter'         => Doctor::where('is_active', true)->count(),
        ];

        // ============ RINGKASAN KUNJUNGAN HARI INI ============
        $kunjunganHariIni = Registration::whereDate('tanggal_kunjungan', $today)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $statusKunjungan = [
            'menunggu'  => $kunjunganHariIni['menunggu'] ?? 0,
            'dipanggil' => $kunjunganHariIni['dipanggil'] ?? 0,
            'diperiksa' => $kunjunganHariIni['diperiksa'] ?? 0,
            'selesai'   => $kunjunganHariIni['selesai'] ?? 0,
            'batal'     => $kunjunganHariIni['batal'] ?? 0,
        ];

        // ============ CHART: KUNJUNGAN 30 HARI ============
        $startDate = now()->subDays(29)->startOfDay();
        $kunjunganRaw = Registration::select(
                DB::raw('DATE(tanggal_kunjungan) as tanggal'),
                DB::raw('COUNT(*) as total')
            )
            ->whereBetween('tanggal_kunjungan', [$startDate, now()])
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->pluck('total', 'tanggal')
            ->toArray();

        $kunjunganChart = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $kunjunganChart[] = [
                'tanggal' => $date,
                'total'   => $kunjunganRaw[$date] ?? 0,
                'label'   => Carbon::parse($date)->format('d M'),
            ];
        }

        // ============ CHART: PENDAPATAN 12 BULAN ============
        $pendapatanRaw = Payment::select(
                DB::raw('MONTH(tanggal_bayar) as bulan'),
                DB::raw('SUM(total) as total')
            )
            ->whereYear('tanggal_bayar', now()->year)
            ->where('status', 'paid')
            ->groupBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        $bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        $pendapatanChart = [];
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $pendapatanChart[] = [
                'bulan' => $bulanLabels[$bulan - 1],
                'total' => (float) ($pendapatanRaw[$bulan] ?? 0),
            ];
        }

        // ============ TOP 5 DOKTER (bulan ini) ============
        $topDokter = Doctor::with('user')
            ->withCount(['registrations' => function ($q) {
                $q->whereMonth('created_at', now()->month)
                  ->whereYear('created_at', now()->year);
            }])
            ->orderByDesc('registrations_count')
            ->limit(5)
            ->get();

        // ============ TOP 5 PENYAKIT (ICD-10) ============
        $topPenyakit = MedicalRecord::select('icd10_code', 'diagnosa', DB::raw('COUNT(*) as total'))
            ->whereNotNull('icd10_code')
            ->where('icd10_code', '!=', '')
            ->whereMonth('created_at', now()->month)
            ->groupBy('icd10_code', 'diagnosa')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Fallback kalau bulan ini kosong
        if ($topPenyakit->isEmpty()) {
            $topPenyakit = MedicalRecord::select('icd10_code', 'diagnosa', DB::raw('COUNT(*) as total'))
                ->whereNotNull('icd10_code')
                ->where('icd10_code', '!=', '')
                ->groupBy('icd10_code', 'diagnosa')
                ->orderByDesc('total')
                ->limit(5)
                ->get();
        }

        // ============ ALERT: OBAT EXPIRED ============
        $obatExpired = Medicine::where('expired_date', '<=', now()->addDays(60))
            ->orderBy('expired_date')
            ->limit(5)
            ->get();

        // ============ ALERT: STOK MENIPIS ============
        $stokMenipisList = Medicine::whereColumn('stok', '<=', 'stok_minimum')
            ->where('stok', '>', 0)
            ->orderBy('stok')
            ->limit(5)
            ->get();

        // ============ KUNJUNGAN TERBARU ============
        $recentRegistrations = Registration::with(['patient', 'doctor.user', 'poliklinik'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'statusKunjungan',
            'kunjunganChart',
            'pendapatanChart',
            'topDokter',
            'topPenyakit',
            'obatExpired',
            'stokMenipisList',
            'recentRegistrations'
        ));
    }
}