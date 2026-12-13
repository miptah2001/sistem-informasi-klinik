<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DoctorRequest;
use App\Models\Doctor;
use App\Models\Poliklinik;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with(['user', 'poliklinik'])
            ->orderByDesc('id')
            ->get();
        return view('admin.doctors.index', compact('doctors'));
    }

    public function create()
    {
        $poliklinik = Poliklinik::where('is_active', true)->orderBy('nama')->get();
        return view('admin.doctors.create', compact('poliklinik'));
    }

    public function store(DoctorRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request) {
            // 1. Buat user
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'phone' => $data['phone'] ?? null,
                'is_active' => $request->boolean('is_active', true),
            ]);
            $user->assignRole('dokter');

            // 2. Upload foto (jika ada)
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('doctors', 'public');
            }

            // 3. Buat dokter
            Doctor::create([
                'user_id' => $user->id,
                'poliklinik_id' => $data['poliklinik_id'],
                'sip_number' => $data['sip_number'],
                'spesialisasi' => $data['spesialisasi'],
                'biaya_konsultasi' => $data['biaya_konsultasi'],
                'bio' => $data['bio'] ?? null,
                'photo' => $photoPath,
                'is_active' => $request->boolean('is_active', true),
            ]);
        });

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Dokter berhasil ditambahkan.');
    }

    public function show(Doctor $doctor)
    {
        $doctor->load(['user', 'poliklinik']);
        return view('admin.doctors.show', compact('doctor'));
    }

    public function edit(Doctor $doctor)
    {
        $doctor->load('user');
        $poliklinik = Poliklinik::where('is_active', true)->orderBy('nama')->get();
        return view('admin.doctors.edit', compact('doctor', 'poliklinik'));
    }

    public function update(DoctorRequest $request, Doctor $doctor)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request, $doctor) {
            // Update user
            $userData = [
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'is_active' => $request->boolean('is_active', true),
            ];
            if (!empty($data['password'])) {
                $userData['password'] = Hash::make($data['password']);
            }
            $doctor->user->update($userData);

            // Upload foto baru
            $photoPath = $doctor->photo;
            if ($request->hasFile('photo')) {
                if ($doctor->photo) Storage::disk('public')->delete($doctor->photo);
                $photoPath = $request->file('photo')->store('doctors', 'public');
            }

            // Update dokter
            $doctor->update([
                'poliklinik_id' => $data['poliklinik_id'],
                'sip_number' => $data['sip_number'],
                'spesialisasi' => $data['spesialisasi'],
                'biaya_konsultasi' => $data['biaya_konsultasi'],
                'bio' => $data['bio'] ?? null,
                'photo' => $photoPath,
                'is_active' => $request->boolean('is_active', true),
            ]);
        });

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Dokter berhasil diperbarui.');
    }

    public function destroy(Doctor $doctor)
    {
        DB::transaction(function () use ($doctor) {
            if ($doctor->photo) Storage::disk('public')->delete($doctor->photo);
            $doctor->user->delete(); // cascade hapus doctor juga
        });

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Dokter berhasil dihapus.');
    }
}