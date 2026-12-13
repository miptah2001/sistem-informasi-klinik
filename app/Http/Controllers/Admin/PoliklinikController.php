<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PoliklinikRequest;
use App\Models\Doctor;
use App\Models\Poliklinik;
use Illuminate\Http\Request;

class PoliklinikController extends Controller
{
    public function index()
    {
        $poliklinik = Poliklinik::withCount('doctors')
            ->with('kepalaPoli.user')
            ->orderBy('kode')
            ->get();
        return view('admin.poliklinik.index', compact('poliklinik'));
    }

    public function create()
    {
        $doctors = Doctor::with('user')->where('is_active', true)->get();
        return view('admin.poliklinik.create', compact('doctors'));
    }

    public function store(PoliklinikRequest $request)
    {
        $data = $request->validated();
        $data['kode'] = Poliklinik::generateKode();
        $data['is_active'] = $request->boolean('is_active', true);

        Poliklinik::create($data);

        return redirect()->route('admin.poliklinik.index')
            ->with('success', 'Poliklinik berhasil ditambahkan.');
    }

    public function show(Poliklinik $poliklinik)
    {
        $poliklinik->load(['doctors.user', 'kepalaPoli.user']);
        return view('admin.poliklinik.show', compact('poliklinik'));
    }

    public function edit(Poliklinik $poliklinik)
    {
        $doctors = Doctor::with('user')->where('is_active', true)->get();
        return view('admin.poliklinik.edit', compact('poliklinik', 'doctors'));
    }

    public function update(PoliklinikRequest $request, Poliklinik $poliklinik)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $poliklinik->update($data);

        return redirect()->route('admin.poliklinik.index')
            ->with('success', 'Poliklinik berhasil diperbarui.');
    }

    public function destroy(Poliklinik $poliklinik)
    {
        if ($poliklinik->doctors()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus poliklinik yang masih memiliki dokter.');
        }

        $poliklinik->delete();

        return redirect()->route('admin.poliklinik.index')
            ->with('success', 'Poliklinik berhasil dihapus.');
    }
}