<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poliklinik;
use App\Models\Registration;
use Illuminate\Http\Request;

class AntrianController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->tanggal ?? today()->toDateString();
        $poliklinik = Poliklinik::where('is_active', true)->orderBy('nama')->get();

        $query = Registration::with(['patient', 'doctor.user', 'poliklinik'])
            ->whereDate('tanggal_kunjungan', $tanggal);

        if ($request->filled('poliklinik_id')) {
            $query->where('poliklinik_id', $request->poliklinik_id);
        }

        $registrations = $query->orderBy('antrian_number')->get();

        // Statistik per status
        $stats = [
            'total' => $registrations->count(),
            'menunggu' => $registrations->where('status', 'menunggu')->count(),
            'dipanggil' => $registrations->where('status', 'dipanggil')->count(),
            'diperiksa' => $registrations->where('status', 'diperiksa')->count(),
            'selesai' => $registrations->where('status', 'selesai')->count(),
        ];

        // Antrian yang sedang dipanggil (untuk display besar)
        $nowServing = $registrations->where('status', 'dipanggil')->first();

        return view('admin.antrian.index', compact(
            'registrations', 'poliklinik', 'tanggal', 'stats', 'nowServing'
        ));
    }

    // API: untuk polling real-time
    public function api(Request $request)
    {
        $tanggal = $request->tanggal ?? today()->toDateString();
        $query = Registration::with(['patient', 'doctor.user'])
            ->whereDate('tanggal_kunjungan', $tanggal);

        if ($request->filled('poliklinik_id')) {
            $query->where('poliklinik_id', $request->poliklinik_id);
        }

        $registrations = $query->orderBy('antrian_number')->get();

        return response()->json([
            'stats' => [
                'total' => $registrations->count(),
                'menunggu' => $registrations->where('status', 'menunggu')->count(),
                'dipanggil' => $registrations->where('status', 'dipanggil')->count(),
                'diperiksa' => $registrations->where('status', 'diperiksa')->count(),
                'selesai' => $registrations->where('status', 'selesai')->count(),
            ],
            'now_serving' => $registrations->where('status', 'dipanggil')->first(),
            'list' => $registrations->map(fn($r) => [
                'id' => $r->id,
                'no_registrasi' => $r->no_registrasi,
                'antrian' => $r->antrian_number,
                'nama' => $r->patient->nama_lengkap,
                'doctor' => $r->doctor->user->name ?? '-',
                'status' => $r->status,
                'status_label' => $r->status_label,
                'status_badge' => $r->status_badge,
            ]),
        ]);
    }

    // Panggil pasien
    public function panggil(Registration $registration)
    {
        if ($registration->status !== 'menunggu') {
            return response()->json(['ok' => false, 'message' => 'Hanya pasien "menunggu" yang bisa dipanggil']);
        }

        $registration->update(['status' => 'dipanggil']);

        return response()->json([
            'ok' => true,
            'message' => "Nomor antrian {$registration->antrian_number} - {$registration->patient->nama_lengkap}",
        ]);
    }
}