<?php

namespace App\Services;

use App\Models\LabRequest;
use App\Models\MedicalRecord;
use App\Models\Payment;
use App\Models\PaymentDetail;
use App\Models\Registration;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    /**
     * Generate Payment otomatis setelah registrasi selesai.
     * Kalkulasi dari:
     * 1. Biaya konsultasi dokter
     * 2. Obat (dari resep)
     * 3. Tindakan (jika ada di RM)
     * 4. Lab test (jika ada request lab)
     */
    public function generateForRegistration(Registration $registration): ?Payment
    {
        // Cek sudah ada payment atau belum
        if ($registration->payment) {
            return $registration->payment;
        }

        $record = $registration->medicalRecord;
        if (!$record) {
            return null; // Belum ada rekam medis, tidak bisa generate
        }

        return DB::transaction(function () use ($registration, $record) {
            $payment = Payment::create([
                'no_invoice' => Payment::generateNoInvoice(),
                'registration_id' => $registration->id,
                'patient_id' => $registration->patient_id,
                'status' => 'pending',
                'subtotal' => 0,
                'total' => 0,
            ]);

            $details = [];

            // ============ 1. KONSULTASI DOKTER ============
            $doctor = $registration->doctor;
            if ($doctor && $doctor->biaya_konsultasi > 0) {
                $details[] = [
                    'item_type' => 'consultation',
                    'item_id' => $doctor->id,
                    'nama_item' => 'Konsultasi ' . ($doctor->spesialisasi ?? 'Dokter') . ' — ' . $doctor->user->name,
                    'qty' => 1,
                    'harga' => $doctor->biaya_konsultasi,
                    'subtotal' => $doctor->biaya_konsultasi,
                ];
            }

            // ============ 2. OBAT ============
            if ($record->prescription) {
                foreach ($record->prescription->items as $item) {
                    $details[] = [
                        'item_type' => 'medicine',
                        'item_id' => $item->medicine_id,
                        'nama_item' => $item->medicine->nama . ' (' . $item->aturan_pakai . ')',
                        'qty' => $item->jumlah,
                        'harga' => $item->harga_satuan,
                        'subtotal' => $item->subtotal,
                    ];
                }
            }

            // ============ 3. TINDAKAN (jika ada) ============
            // Untuk saat ini tindakan hanya text di RM, nanti bisa dikembangkan
            // ke tabel medical_actions dengan relasi ke RM

            // ============ 4. LAB (jika ada) ============
            $labRequests = LabRequest::where('medical_record_id', $record->id)->get();
            foreach ($labRequests as $lab) {
                if ($lab->labTest) {
                    $details[] = [
                        'item_type' => 'lab',
                        'item_id' => $lab->lab_test_id,
                        'nama_item' => 'Lab: ' . $lab->labTest->nama,
                        'qty' => 1,
                        'harga' => $lab->labTest->harga,
                        'subtotal' => $lab->labTest->harga,
                    ];
                }
            }

            // ============ SIMPAN DETAILS ============
            $subtotal = 0;
            foreach ($details as $d) {
                $payment->details()->create($d);
                $subtotal += $d['subtotal'];
            }

            $payment->update([
                'subtotal' => $subtotal,
                'total' => $subtotal,
            ]);

            return $payment;
        });
    }

    /**
     * Proses pembayaran
     */
    public function processPayment(Payment $payment, array $data): Payment
    {
        if ($payment->status === 'paid') {
            throw new \Exception('Pembayaran sudah diproses sebelumnya.');
        }

        return DB::transaction(function () use ($payment, $data) {
            $diskon = (float) ($data['diskon'] ?? 0);
            $pajak = (float) ($data['pajak'] ?? 0);
            $total = $payment->subtotal - $diskon + $pajak;

            $jumlahBayar = (float) ($data['jumlah_bayar'] ?? $total);
            $kembalian = $jumlahBayar - $total;

            if ($kembalian < 0) {
                throw new \Exception('Jumlah bayar kurang dari total tagihan.');
            }

            $payment->update([
                'diskon' => $diskon,
                'pajak' => $pajak,
                'total' => $total,
                'metode_bayar' => $data['metode_bayar'],
                'status' => 'paid',
                'jumlah_bayar' => $jumlahBayar,
                'kembalian' => $kembalian,
                'tanggal_bayar' => now(),
                'kasir_id' => auth()->id(),
                'catatan' => $data['catatan'] ?? null,
            ]);

            // Update status registrasi jadi 'selesai'
            $payment->registration->update(['status' => 'selesai']);

            return $payment;
        });
    }
}