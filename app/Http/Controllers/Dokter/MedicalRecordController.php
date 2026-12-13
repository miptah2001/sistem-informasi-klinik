<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Http\Requests\MedicalRecordRequest;
use App\Models\MedicalRecord;
use App\Models\Registration;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MedicalRecordController extends Controller
{
    /**
     * Form rekam medis (dipanggil dari antrian)
     */
    public function create(Registration $registration)
    {
        $user = auth()->user();
        $doctor = $user->doctor;

        // Cek dokter pemilik
        if (!$doctor || $registration->doctor_id !== $doctor->id) {
            abort(403, 'Anda tidak berhak mengakses pasien ini.');
        }

        // Cek sudah ada rekam medis atau belum
        if ($registration->medicalRecord) {
            return redirect()
                ->route('dokter.medical-records.edit', $registration)
                ->with('info', 'Rekam medis sudah ada, silakan edit.');
        }

        $registration->load(['patient', 'doctor.user', 'poliklinik']);
        $patient = $registration->patient;

        return view('dokter.medical-records.create', compact('registration', 'patient'));
    }

    /**
     * Simpan rekam medis
     */
    public function store(MedicalRecordRequest $request, Registration $registration)
    {
        $user = auth()->user();
        $doctor = $user->doctor;

        if (!$doctor || $registration->doctor_id !== $doctor->id) {
            abort(403);
        }

        if ($registration->medicalRecord) {
            return back()->with('error', 'Rekam medis sudah ada.');
        }

        DB::transaction(function () use ($request, $registration, $doctor) {
            MedicalRecord::create([
                'registration_id' => $registration->id,
                'patient_id' => $registration->patient_id,
                'doctor_id' => $doctor->id,
                ...$request->validated(),
            ]);

            // Update status registrasi = diperiksa
            $registration->update(['status' => 'diperiksa']);
        });

        return redirect()
            ->route('dokter.medical-records.edit', $registration)
            ->with('success', 'Rekam medis berhasil disimpan. Silakan buat resep jika diperlukan.');
    }

    /**
     * Form edit rekam medis (dari detail / edit)
     */
    public function edit(Registration $registration)
    {
        $user = auth()->user();
        $doctor = $user->doctor;

        if (!$doctor || $registration->doctor_id !== $doctor->id) {
            abort(403);
        }

        $record = $registration->medicalRecord;
        if (!$record) {
            return redirect()->route('dokter.medical-records.create', $registration);
        }

        $registration->load(['patient', 'doctor.user', 'poliklinik']);
        $record->load('prescription.items.medicine');

        return view('dokter.medical-records.edit', compact('registration', 'record'));
    }

    public function update(MedicalRecordRequest $request, Registration $registration)
    {
        $record = $registration->medicalRecord;
        if (!$record) abort(404);

        $record->update($request->validated());

        return redirect()
            ->route('dokter.medical-records.edit', $registration)
            ->with('success', 'Rekam medis berhasil diperbarui.');
    }

    /**
     * Riwayat medis pasien
     */
    public function history($patientId)
    {
        $patient = \App\Models\Patient::findOrFail($patientId);
        $records = MedicalRecord::with(['registration.poliklinik', 'doctor.user', 'prescription.items.medicine'])
            ->where('patient_id', $patientId)
            ->latest()
            ->paginate(15);

        return view('dokter.medical-records.history', compact('patient', 'records'));
    }

    /**
     * Print rekam medis (PDF)
     */
    public function print(MedicalRecord $record)
    {
        $record->load(['patient', 'doctor.user', 'registration.poliklinik', 'prescription.items.medicine']);
        $pdf = Pdf::loadView('dokter.medical-records.pdf', compact('record'));
        return $pdf->stream("RekamMedis-{$record->patient->no_rm}-{$record->id}.pdf");
    }

    /**
     * Print surat sakit
     */
    public function suratSakit(MedicalRecord $record)
    {
        $record->load(['patient', 'doctor.user', 'registration.poliklinik']);
        $pdf = Pdf::loadView('dokter.medical-records.surat-sakit-pdf', compact('record'));
        return $pdf->stream("SuratSakit-{$record->patient->no_rm}.pdf");
    }

    /**
     * Print surat keterangan sehat
     */
    public function suratSehat(MedicalRecord $record)
    {
        $record->load(['patient', 'doctor.user', 'registration.poliklinik']);
        $pdf = Pdf::loadView('dokter.medical-records.surat-sehat-pdf', compact('record'));
        return $pdf->stream("SuratSehat-{$record->patient->no_rm}.pdf");
    }
         public function selesai(Registration $registration)
    {
        $user = auth()->user();
        $doctor = $user->doctor;

        if (!$doctor || $registration->doctor_id !== $doctor->id) {
            abort(403);
        }

        // 1. Ubah status registrasi
        $registration->update(['status' => 'selesai']);

        // 2. Buat Tagihan Otomatis
        $cekPembayaran = \App\Models\Payment::where('registration_id', $registration->id)->first();
        
        if (!$cekPembayaran) {
            \App\Models\Payment::create([
                'registration_id' => $registration->id,
                'patient_id'      => $registration->patient_id, // Wajib diisi karena ada di $fillable
                'no_invoice'      => \App\Models\Payment::generateNoInvoice(), // Pakai helper dari Model
                'subtotal'        => 0, 
                'total'           => 0, 
                'status'          => 'pending',
            ]);
        }

        return redirect()
            ->route('dokter.antrian')
            ->with('success', 'Pemeriksaan selesai. Tagihan otomatis dibuat dan dikirim ke Kasir.');
    }
}