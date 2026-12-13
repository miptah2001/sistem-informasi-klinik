<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;
use App\Models\Medicine;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrescriptionController extends Controller
{
    public function create(MedicalRecord $record)
    {
        // Cek dokter pemilik
        $doctor = auth()->user()->doctor;
        if (!$doctor || $record->doctor_id !== $doctor->id) abort(403);

        if ($record->prescription) {
            return redirect()
                ->route('dokter.prescriptions.edit', $record->prescription)
                ->with('info', 'Resep sudah ada, silakan edit.');
        }

        $record->load(['patient', 'registration']);
        $medicines = Medicine::active()->stokTersedia()->with('category')->orderBy('nama')->get();

        return view('dokter.prescriptions.create', compact('record', 'medicines'));
    }

    public function store(Request $request, MedicalRecord $record)
    {
        $doctor = auth()->user()->doctor;
        if (!$doctor || $record->doctor_id !== $doctor->id) abort(403);

        $validated = $request->validate([
            'catatan' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.medicine_id' => 'required|exists:medicines,id',
            'items.*.jumlah' => 'required|integer|min:1',
            'items.*.aturan_pakai' => 'required|string|max:100',
        ], [
            'items.required' => 'Minimal 1 obat harus dipilih.',
            'items.*.medicine_id.required' => 'Obat wajib dipilih.',
            'items.*.jumlah.required' => 'Jumlah wajib diisi.',
            'items.*.aturan_pakai.required' => 'Aturan pakai wajib diisi.',
        ]);

        DB::transaction(function () use ($validated, $record) {
            $prescription = Prescription::create([
                'medical_record_id' => $record->id,
                'kode_resep' => Prescription::generateKode(),
                'status' => 'pending',
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $total = 0;
            foreach ($validated['items'] as $item) {
                $medicine = Medicine::findOrFail($item['medicine_id']);
                $subtotal = $medicine->harga_jual * $item['jumlah'];

                PrescriptionItem::create([
                    'prescription_id' => $prescription->id,
                    'medicine_id' => $medicine->id,
                    'jumlah' => $item['jumlah'],
                    'aturan_pakai' => $item['aturan_pakai'],
                    'harga_satuan' => $medicine->harga_jual,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }
        });

        return redirect()
            ->route('dokter.medical-records.edit', $record->registration_id)
            ->with('success', 'Resep berhasil dibuat.');
    }

    public function edit(Prescription $prescription)
    {
        $doctor = auth()->user()->doctor;
        if (!$doctor || $prescription->medicalRecord->doctor_id !== $doctor->id) abort(403);

        $prescription->load(['items.medicine', 'medicalRecord.patient']);
        $medicines = Medicine::active()->with('category')->orderBy('nama')->get();

        return view('dokter.prescriptions.edit', compact('prescription', 'medicines'));
    }

    public function update(Request $request, Prescription $prescription)
    {
        $doctor = auth()->user()->doctor;
        if (!$doctor || $prescription->medicalRecord->doctor_id !== $doctor->id) abort(403);

        if ($prescription->status !== 'pending') {
            return back()->with('error', 'Resep sudah diproses, tidak dapat diubah.');
        }

        $validated = $request->validate([
            'catatan' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.medicine_id' => 'required|exists:medicines,id',
            'items.*.jumlah' => 'required|integer|min:1',
            'items.*.aturan_pakai' => 'required|string|max:100',
        ]);

        DB::transaction(function () use ($validated, $prescription) {
            $prescription->update(['catatan' => $validated['catatan'] ?? null]);

            // Hapus item lama, buat baru
            $prescription->items()->delete();

            foreach ($validated['items'] as $item) {
                $medicine = Medicine::findOrFail($item['medicine_id']);
                $subtotal = $medicine->harga_jual * $item['jumlah'];

                PrescriptionItem::create([
                    'prescription_id' => $prescription->id,
                    'medicine_id' => $medicine->id,
                    'jumlah' => $item['jumlah'],
                    'aturan_pakai' => $item['aturan_pakai'],
                    'harga_satuan' => $medicine->harga_jual,
                    'subtotal' => $subtotal,
                ]);
            }
        });

        return redirect()
            ->route('dokter.medical-records.edit', $prescription->medical_record_id)
            ->with('success', 'Resep berhasil diperbarui.');
    }

    public function destroy(Prescription $prescription)
    {
        $doctor = auth()->user()->doctor;
        if (!$doctor || $prescription->medicalRecord->doctor_id !== $doctor->id) abort(403);

        if ($prescription->status !== 'pending') {
            return back()->with('error', 'Resep sudah diproses.');
        }

        $recordId = $prescription->medical_record_id;
        $prescription->delete();

        return redirect()
            ->route('dokter.medical-records.edit', $recordId)
            ->with('success', 'Resep berhasil dihapus.');
    }
}