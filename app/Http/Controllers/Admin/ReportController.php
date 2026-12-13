<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\Payment;
use App\Models\Poliklinik;
use App\Models\Registration;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    // ============ LAPORAN KUNJUNGAN ============
    public function kunjungan(Request $request)
    {
        $data = $this->getKunjunganData($request);

        return view('admin.reports.kunjungan', $data);
    }

    public function kunjunganExcel(Request $request)
    {
        $data = $this->getKunjunganData($request);
        
        return Excel::download(
            new \App\Exports\KunjunganExport($data['registrations'], $data['filters']),
            'laporan-kunjungan-' . now()->format('Ymd-His') . '.xlsx'
        );
    }

    public function kunjunganPdf(Request $request)
    {
        $data = $this->getKunjunganData($request);
        $pdf = Pdf::loadView('admin.reports.kunjungan-pdf', $data)
            ->setPaper('a4', 'landscape');
        return $pdf->stream('laporan-kunjungan-' . now()->format('Ymd') . '.pdf');
    }

    private function getKunjunganData(Request $request): array
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $query = Registration::with(['patient', 'doctor.user', 'poliklinik'])
            ->whereBetween('tanggal_kunjungan', [$startDate, $endDate]);

        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }
        if ($request->filled('poliklinik_id')) {
            $query->where('poliklinik_id', $request->poliklinik_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $registrations = $query->orderBy('tanggal_kunjungan')->get();

        $doctors = Doctor::with('user')->orderBy('id')->get();
        $poliklinik = Poliklinik::orderBy('nama')->get();

        return [
            'registrations' => $registrations,
            'doctors' => $doctors,
            'poliklinik' => $poliklinik,
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'doctor_id' => $request->doctor_id,
                'poliklinik_id' => $request->poliklinik_id,
                'status' => $request->status,
            ],
        ];
    }

    // ============ LAPORAN PENDAPATAN ============
    public function pendapatan(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $payments = Payment::with(['patient', 'registration.poliklinik', 'kasir'])
            ->where('status', 'paid')
            ->whereBetween('tanggal_bayar', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->orderBy('tanggal_bayar')
            ->get();

        // Group by date
        $daily = $payments->groupBy(function ($p) {
            return $p->tanggal_bayar->format('Y-m-d');
        })->map(function ($group) {
            return [
                'tanggal' => $group->first()->tanggal_bayar->format('d/m/Y'),
                'jumlah_transaksi' => $group->count(),
                'total' => $group->sum('total'),
            ];
        });

        $stats = [
            'total_transaksi' => $payments->count(),
            'total_pendapatan' => $payments->sum('total'),
            'total_diskon' => $payments->sum('diskon'),
            'rata_rata' => $payments->count() > 0 ? $payments->sum('total') / $payments->count() : 0,
        ];

        return view('admin.reports.pendapatan', compact('payments', 'daily', 'stats', 'startDate', 'endDate'));
    }

    public function pendapatanPdf(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $payments = Payment::with(['patient', 'registration.poliklinik'])
            ->where('status', 'paid')
            ->whereBetween('tanggal_bayar', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->orderBy('tanggal_bayar')
            ->get();

        $stats = [
            'total_transaksi' => $payments->count(),
            'total_pendapatan' => $payments->sum('total'),
        ];

        $pdf = Pdf::loadView('admin.reports.pendapatan-pdf', compact('payments', 'stats', 'startDate', 'endDate'));
        return $pdf->stream('laporan-pendapatan-' . now()->format('Ymd') . '.pdf');
    }

    // ============ LAPORAN STOK ============
    public function stok(Request $request)
    {
        $query = Medicine::with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('filter')) {
            if ($request->filter === 'menipis') {
                $query->whereColumn('stok', '<=', 'stok_minimum')->where('stok', '>', 0);
            } elseif ($request->filter === 'habis') {
                $query->where('stok', 0);
            } elseif ($request->filter === 'expired') {
                $query->where('expired_date', '<', now());
            }
        }

        $medicines = $query->orderBy('nama')->get();

        $stats = [
            'total_item' => $medicines->count(),
            'total_nilai_stok' => $medicines->sum(fn($m) => $m->stok * $m->harga_beli),
            'total_nilai_jual' => $medicines->sum(fn($m) => $m->stok * $m->harga_jual),
            'menipis' => $medicines->filter(fn($m) => $m->stok <= $m->stok_minimum && $m->stok > 0)->count(),
            'habis' => $medicines->where('stok', 0)->count(),
            'expired' => $medicines->filter(fn($m) => $m->is_expired)->count(),
        ];

        $categories = \App\Models\MedicineCategory::orderBy('nama')->get();

        return view('admin.reports.stok', compact('medicines', 'stats', 'categories'));
    }

    public function stokPdf(Request $request)
    {
        $medicines = Medicine::with('category')->orderBy('nama')->get();
        $stats = [
            'total_item' => $medicines->count(),
            'total_nilai_stok' => $medicines->sum(fn($m) => $m->stok * $m->harga_beli),
            'total_nilai_jual' => $medicines->sum(fn($m) => $m->stok * $m->harga_jual),
        ];

        $pdf = Pdf::loadView('admin.reports.stok-pdf', compact('medicines', 'stats'))
            ->setPaper('a4', 'landscape');
        return $pdf->stream('laporan-stok-' . now()->format('Ymd') . '.pdf');
    }
}