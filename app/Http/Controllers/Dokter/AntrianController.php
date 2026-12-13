<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Registration;

class AntrianController extends Controller
{
    public function index()
    {
        $doctor = auth()->user()->doctor;
        if (!$doctor) abort(403);

        $registrations = Registration::today()
            ->byDoctor($doctor->id)
            ->with(['patient', 'poliklinik'])
            ->orderBy('antrian_number')
            ->get();

        return view('dokter.antrian', compact('doctor', 'registrations'));
    }

    public function panggil(Registration $registration)
    {
        $doctor = auth()->user()->doctor;
        if (!$doctor || $registration->doctor_id !== $doctor->id) abort(403);

        if ($registration->status !== 'menunggu') {
            return response()->json(['ok' => false, 'message' => 'Status tidak valid']);
        }

        $registration->update(['status' => 'dipanggil']);

        return response()->json([
            'ok' => true,
            'message' => "Pasien {$registration->patient->nama_lengkap} dipanggil",
        ]);
    }
}