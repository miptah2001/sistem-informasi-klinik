<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Poliklinik;


class DoctorPublicController extends Controller
{
    public function index()
    {
        $poliklinik = Poliklinik::where('is_active', true)->orderBy('nama')->get();

        $doctors = Doctor::with(['user','poliklinik','jadwal'])
            ->where('is_active', true)->orderBy('id')->get();

        return view('public.dokter.index', compact('doctors','poliklinik'));
    }

     public function show(Doctor $doctor)
    {
        if (!$doctor->is_active) abort(404);

        $doctor->load(['user', 'poliklinik', 'jadwal' => function ($q) {
            $q->where('is_active', true)->orderByRaw("FIELD(hari, 'senin','selasa','rabu','kamis','jumat','sabtu','minggu')");
        }]);

        $relatedDoctors = Doctor::with(['user', 'poliklinik'])
            ->where('is_active', true)
            ->where('id', '!=', $doctor->id)
            ->where('poliklinik_id', $doctor->poliklinik_id)
            ->limit(3)
            ->get();

        return view('public.dokter.show', compact('doctor', 'relatedDoctors'));
    }
}
