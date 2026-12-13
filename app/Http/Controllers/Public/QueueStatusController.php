<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;

class QueueStatusController extends Controller
{
    public function index()
    {
        return view('public.antrian');
    }

    public function show(Request $request)
    {
        $request->validate([
            'no_registrasi' => 'required|string',
        ]);

        $registration = Registration::with(['patient', 'doctor.user', 'poliklinik'])
            ->where('no_registrasi', strtoupper(trim($request->no_registrasi)))
            ->first();

        return view('public.antrian', compact('registration'));
    }
}