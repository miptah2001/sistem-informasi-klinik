<?php

namespace App\Http\Controllers\Apoteker;

use App\Http\Controllers\Controller;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrescriptionController extends Controller
{
    public function index(Request $request)
    {
        $query = Prescription::with(['medicalRecord.patient','medicalRecord.doctor.user','items.medicine']);

        if($request->filled('status')){
            $query->where('status', $request->status);
        }else {
            $query->whereIn('status',['pending','disiapkan']);
        }

        if($request->filled('search')){
            $q = $request->search;
            $query->where(fn($qb) => $qb->where('kode_resep', 'like', "%$q%")
                ->orWhereHas('medicalRecord.patient', fn($p)=>
                $p->where('nama_lengkap','like',"%$q%")));
        }

        $prescriptions = $query->latest()->paginate(15)->withQueryString();
        return view('apoteker.prescriptions.index', compact('prescriptions'));
    }

    public function show(Prescription $prescription)
    {
        $prescription->load([
            'medicalRecord.patient',
            'medicalRecord.doctor.user',
            'medicalRecord.registration.poliklinik',
            'items.medicine',
        ]);
        return view('apoteker.prescriptions.show', compact('prescription'));
    }
/**
     * Proses resep: pending → disiapkan
     * + Auto-kurangi stok obat
     */
    public function process(Prescription $prescription)
    {
        if($prescription->status !== 'pending'){

            return back()->with('error','Hanya resep pending yang bisa diproses');
        }

        // cek stok dulu

        $kurangStok = [];

        foreach($prescription->items as $item){
            if($item->medicine->stok < $item->jumlah){
                $kurangStok[] = "{$item->medicine->nama} (butuh {$item->jumlah}, tersedia {$item->medicine->stok})";
            }
        }
       if (!empty($kurangStok)) {
            return back()->with('error', 'Stok tidak mencukupi: ' . implode(', ', $kurangStok));
        } 
        try {
            DB::transaction(function () use ($prescription) {
                // Kurangi stok setiap item
                foreach ($prescription->items as $item) {
                    $item->medicine->reduceStock(
                        $item->jumlah,
                        "Resep {$prescription->kode_resep}"
                    );
                }

                $prescription->update(['status' => 'disiapkan']);
            });

            return redirect()
                ->route('apoteker.prescriptions.show', $prescription)
                ->with('success', 'Resep berhasil diproses. Stok obat sudah dikurangi.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal proses resep: ' . $e->getMessage());
        }
    }
    /**
     * Tandai selesai (obat sudah siap)
     */
    public function finish(Prescription $prescription)
    {
        if ($prescription->status !== 'disiapkan') {
            return back()->with('error', 'Status tidak valid.');
        }

        $prescription->update(['status' => 'selesai']);
        return redirect()->route('apoteker.prescriptions.show', $prescription)
            ->with('success', 'Obat siap diambil pasien.');
    }
    /**
     * Tandai diambil (pasien sudah ambil obat)
     */
    public function pickup(Prescription $prescription)
    {
        if($prescription->status !== 'selesai'){
            return back()->with('error','Status tidak valid');
        }
        $prescription->update(['status' => 'diambil']);
        return redirect()->route('apoteker.prescriptions.show', $prescription)->with('success','Obat sudah diambil pasien');
    }
}
