<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MedicineRequest;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class MedicineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Medicine::with('category');

        if($request->filled('search')){
            $q->$request->search;
            $query->where(fn($qb) => $qb->where('nama','like',"%$q%")
                    ->onWhere('kode','like',"%$q%"));
        }

        if($request->filled('category_id')){
            $query->where('category_id', $request->category_id);
        }

        if($request->filled('status')){
            if($request->status === 'menipis'){
                $query->whereColum('stok','<=', 'stok_minimum')->where('stok','>',0);

            } elseif($request->status === 'habis'){
                $query->where('stok',0);
            }elseif($request->status === 'expired'){
                $query->where('expired_date','<',now());
            }
        }

        $medicines = $query->orderBy('nama')->paginate(20)->withQueryString();
        $categories = MedicineCategory::orderBy('nama')->get();

        return view('admin.medicines.index', compact('medicines','categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = MedicineCategory::orderBy('nama')->get();
    
    
    $suppliers = \App\Models\Supplier::orderBy('nama')->get(); 
        $categories = MedicineCategory::orderBy('nama')->get();
        return view('admin.medicines.create', compact('categories','suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MedicineRequest $request)
    {
        $data = $request->validated();
        $data['kode'] = Medicine::generateKode();
        $data['is_active'] = $request->boolean('is_active', true);

        if($request->hasFile('photo')){
            $data['photo'] = $request->file('photo')->store('medicines','public');
        }

        $medicine = Medicine::create($data);

        // catat stock in awal

        if($medicine->stok > 0){
            StockMovement::create([
                'medicine_id' => $medicine->id,
                'tipe' => 'in',
                'jumlah' => $medicine->stok,
                'stok_sebelum' => 0,
                'stok_sesudah' => $medicine->stok,
                'keterangan' => 'Stok awal saat obat ditambahkan',
                'user_id' => auth()->id(),
            ]);
        }

        return redirect()->route('admin.medicines.index')->with('success', "Obat{$medicine->nama} berhasil di tambahkan");
    }

    /**
     * Display the specified resource.
     */
    public function show(Medicine $medicine)
    {
        $medicine->load(['category','stockMovements' => fn($q) => $q->latest()->limit(20)]);

        return view('admin.medicines.show', compact('medicine'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Medicine $medicine)
    {
        $categories = MedicineCategory::orderBy('nama')->get();
    $suppliers = \App\Models\Supplier::orderBy('nama')->get();
        $categories = MedicineCategory::orderBy('nama')->get();
        return view('admin.medicines.edit',compact('medicine','categories','suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MedicineRequest $request, Medicine $medicine)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        // cek perubahan stok lama

        $stokLama = $medicine->stok;

        if($request->hasFile('photo')){
            if($medicine->photo) Storage::disk('public')->delete($medicine->photo);
            $data['photo'] = $request->file('photo')->store('medicines','public');
        }

        $medicine->update($data);
        
        //kalau stok berubah manual, catat adjust

        if($stokLama != $medicine->stok){
            StockMovement::create([
                'medicine_id' => $medicine->id,
                'tipe' =>  'adjust',
                'jumlah' => abs($medicine->stok - $stokLama),
                'stok_sebelum' => $stokLama,
                'stok_sesudah' => $medicine->stok,
                'keterangan' => 'Penyesuaian stok via edit obat',
                'user_id' => auth()->id(),
            ]);
        }

        return redirect()->route('admin.medicines.index')->with('success','data obat berhasil di perbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Medicine $medicine)
    {
        if($medicine->photo) Storage::disk('public')->delete($medicine->photo);

        $medicine->delete();
        return redirect()->route('admin.medicine.index')->with('success','Obat berhasil di hapus');
    }
}
