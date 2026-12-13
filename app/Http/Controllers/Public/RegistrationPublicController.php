<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\JadwalDokter;
use App\Models\Patient;
use App\Models\Poliklinik;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationPublicController extends Controller
{
    public function create(Request $request)
    {
        $poliklinik = Poliklinik::where('is_active', true)->orderBy('nama')->get();
        $doctors = Doctor::with(['user', 'poliklinik', 'jadwal'])
            ->where('is_active', true)
            ->get();

        $selectedDoctor = null;
        if ($request->filled('doctor_id')) {
            $selectedDoctor = Doctor::with('jadwal')->find($request->doctor_id);
        }

        return view('public.pendaftaran', compact('poliklinik', 'doctors', 'selectedDoctor'));
    }

    public function store(Request $request)
    {
        // Mode: existing patient (by no_rm) atau new patient
        $mode = $request->input('mode', 'new');

        $rules = [
            'mode' => 'required|in:new,existing',
            'doctor_id' => 'required|exists:doctors,id',
            'tanggal_kunjungan' => 'required|date|after_or_equal:today',
            'keluhan' => 'required|string|max:500',
            'jenis_pasien' => 'required|in:umum,bpjs,asuransi',
        ];

        if ($mode === 'existing') {
            $rules['no_rm'] = 'required|exists:patients,no_rm';
        } else {
            $rules = array_merge($rules, [
                'nama_lengkap' => 'required|string|max:100',
                'nik' => 'required|digits:16|unique:patients,nik',
                'tempat_lahir' => 'required|string|max:50',
                'tanggal_lahir' => 'required|date|before:today',
                'jenis_kelamin' => 'required|in:L,P',
                'no_telp' => 'required|string|max:20',
                'alamat' => 'required|string',
                'email' => 'nullable|email',
            ]);
        }

        $validated = $request->validate($rules, [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus 16 digit.',
            'nik.unique' => 'NIK sudah terdaftar.',
            'no_rm.required' => 'No. RM wajib diisi.',
            'no_rm.exists' => 'No. RM tidak ditemukan.',
            'doctor_id.required' => 'Dokter wajib dipilih.',
            'tanggal_kunjungan.after_or_equal' => 'Tanggal kunjungan tidak boleh di masa lalu.',
            'keluhan.required' => 'Keluhan wajib diisi.',
        ]);

        try {
            $registration = DB::transaction(function () use ($validated, $mode) {
                // Get or create patient
                if ($mode === 'existing') {
                    $patient = Patient::where('no_rm', $validated['no_rm'])->firstOrFail();
                } else {
                    $patient = Patient::create([
                        'no_rm' => Patient::generateNoRm(),
                        'nik' => $validated['nik'],
                        'nama_lengkap' => $validated['nama_lengkap'],
                        'tempat_lahir' => $validated['tempat_lahir'],
                        'tanggal_lahir' => $validated['tanggal_lahir'],
                        'jenis_kelamin' => $validated['jenis_kelamin'],
                        'no_telp' => $validated['no_telp'],
                        'alamat' => $validated['alamat'],
                        'email' => $validated['email'] ?? null,
                        'golongan_darah' => '-',
                    ]);
                }

                $doctor = Doctor::findOrFail($validated['doctor_id']);

                // Generate antrian
                $antrian = Registration::where('doctor_id', $doctor->id)
                    ->whereDate('tanggal_kunjungan', $validated['tanggal_kunjungan'])
                    ->where('status', '!=', 'batal')
                    ->max('antrian_number') + 1;

                return Registration::create([
                    'no_registrasi' => Registration::generateNoRegistrasi(),
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctor->id,
                    'poliklinik_id' => $doctor->poliklinik_id,
                    'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
                    'keluhan' => $validated['keluhan'],
                    'jenis_pasien' => $validated['jenis_pasien'],
                    'status' => 'menunggu',
                    'antrian_number' => $antrian ?? 1,
                ]);
            });

            return redirect()
                ->route('public.pendaftaran.sukses', $registration->no_registrasi);
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal mendaftar: ' . $e->getMessage());
        }
    }

    public function success(string $no_registrasi)
    {
        $registration = Registration::with(['patient', 'doctor.user', 'poliklinik'])
            ->where('no_registrasi', $no_registrasi)
            ->firstOrFail();

        return view('public.pendaftaran-sukses', compact('registration'));
    }
}