<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\JadwalDokterRequest;
use App\Models\Doctor;
use App\Models\JadwalDokter;
use App\Models\Poliklinik;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $query = JadwalDokter::with(['doctor.user', 'poliklinik']);

        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }
        if ($request->filled('hari')) {
            $query->where('hari', $request->hari);
        }

        $jadwal = $query->orderByRaw("FIELD(hari, 'senin','selasa','rabu','kamis','jumat','sabtu','minggu')")
            ->orderBy('jam_mulai')
            ->get();

        $doctors = Doctor::with('user')->orderBy('id')->get();

        return view('admin.jadwal.index', compact('jadwal', 'doctors'));
    }

    public function create()
    {
        $doctors = Doctor::with('user')->where('is_active', true)->get();
        $poliklinik = Poliklinik::where('is_active', true)->get();
        return view('admin.jadwal.create', compact('doctors', 'poliklinik'));
    }

    public function store(JadwalDokterRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        JadwalDokter::create($data);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal dokter berhasil ditambahkan.');
    }

    public function show(JadwalDokter $jadwal)
    {
        $jadwal->load(['doctor.user', 'poliklinik']);
        return view('admin.jadwal.show', compact('jadwal'));
    }

    public function edit(JadwalDokter $jadwal)
    {
        $doctors = Doctor::with('user')->where('is_active', true)->get();
        $poliklinik = Poliklinik::where('is_active', true)->get();
        return view('admin.jadwal.edit', compact('jadwal', 'doctors', 'poliklinik'));
    }

    public function update(JadwalDokterRequest $request, JadwalDokter $jadwal)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $jadwal->update($data);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal dokter berhasil diperbarui.');
    }

    public function destroy(JadwalDokter $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal dokter berhasil dihapus.');
    }
}