<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistrationRequest;
use App\Models\Doctor;
use App\Models\JadwalDokter;
use App\Models\Patient;
use App\Models\Poliklinik;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $query = Registration::with(['patient', 'doctor.user', 'poliklinik']);

        // Filter
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_kunjungan', $request->tanggal);
        } else {
            $query->whereDate('tanggal_kunjungan', today());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('poliklinik_id')) {
            $query->where('poliklinik_id', $request->poliklinik_id);
        }

        if ($request->filled('search')) {
            $q = $request->search;
            $query->whereHas('patient', fn($p) => 
                $p->where('nama_lengkap', 'like', "%$q%")
                  ->orWhere('no_rm', 'like', "%$q%")
            )->orWhere('no_registrasi', 'like', "%$q%");
        }

        $registrations = $query->orderBy('antrian_number')->paginate(20)->withQueryString();
        $poliklinik = Poliklinik::where('is_active', true)->orderBy('nama')->get();

        return view('admin.registrations.index', compact('registrations', 'poliklinik'));
    }

    public function create()
    {
        $patients = Patient::orderBy('nama_lengkap')->get();
        $poliklinik = Poliklinik::where('is_active', true)->get();
        $doctors = Doctor::with('user')->where('is_active', true)->get();
        return view('admin.registrations.create', compact('patients', 'poliklinik', 'doctors'));
    }

    public function store(RegistrationRequest $request)
    {
        $data = $request->validated();

        // Cek kuota dokter pada tanggal tersebut
        $antrian = Registration::generateAntrianNumber($data['doctor_id'], $data['tanggal_kunjungan']);

        if ($data['jadwal_id']) {
            $jadwal = JadwalDokter::find($data['jadwal_id']);
            if ($jadwal && $antrian > $jadwal->kuota) {
                return back()->withInput()->with('error', 'Kuota dokter pada jadwal ini sudah penuh.');
            }
        }

        $data['no_registrasi'] = Registration::generateNoRegistrasi();
        $data['antrian_number'] = $antrian;
        $data['status'] = 'menunggu';

        $reg = Registration::create($data);

        return redirect()
            ->route('admin.registrations.show', $reg)
            ->with('success', "Registrasi {$reg->no_registrasi} berhasil. Nomor antrian: {$reg->antrian_number}");
    }

    public function show(Registration $registration)
    {
        $registration->load(['patient', 'doctor.user', 'poliklinik', 'jadwal']);
        return view('admin.registrations.show', compact('registration'));
    }

    public function edit(Registration $registration)
    {
        $patients = Patient::orderBy('nama_lengkap')->get();
        $poliklinik = Poliklinik::where('is_active', true)->get();
        $doctors = Doctor::with('user')->where('is_active', true)->get();
        return view('admin.registrations.edit', compact('registration', 'patients', 'poliklinik', 'doctors'));
    }

    public function update(RegistrationRequest $request, Registration $registration)
    {
        $registration->update($request->validated());
        return redirect()
            ->route('admin.registrations.show', $registration)
            ->with('success', 'Registrasi berhasil diperbarui.');
    }

    public function destroy(Registration $registration)
    {
        $registration->delete();
        return redirect()->route('admin.registrations.index')
            ->with('success', 'Registrasi berhasil dihapus.');
    }

    // ============ ACTION METHODS ============

    public function panggil(Registration $registration)
    {
        if (!in_array($registration->status, ['menunggu'])) {
            return response()->json(['ok' => false, 'message' => 'Status tidak valid']);
        }

        $registration->update(['status' => 'dipanggil']);

        return response()->json([
            'ok' => true,
            'message' => "Pasien {$registration->patient->nama_lengkap} dipanggil",
        ]);
    }

    public function periksa(Registration $registration)
    {
        $registration->update(['status' => 'diperiksa']);
        return back()->with('success', 'Pasien sedang diperiksa.');
    }

    public function selesai(Registration $registration)
{
    $registration->update(['status' => 'selesai']);

    // Auto-generate payment
    try {
        app(\App\Services\PaymentService::class)->generateForRegistration($registration);
    } catch (\Exception $e) {
        // Log tapi jangan block
        \Log::warning('Gagal generate payment: ' . $e->getMessage());
    }

    return back()->with('success', 'Kunjungan selesai. Invoice otomatis dibuat.');
}
    public function batal(Registration $registration)
    {
        $registration->update(['status' => 'batal']);
        return back()->with('success', 'Registrasi dibatalkan.');
    }
}