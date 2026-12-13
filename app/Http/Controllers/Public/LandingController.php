<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Banner;
use App\Models\ContactMessage;
use App\Models\Doctor;
use App\Models\JadwalDokter;
use App\Models\Poliklinik;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $banners = Banner::active()->get();
        $poliklinik = Poliklinik::where('is_active', true)->orderBy('nama')->get();
        $doctors = Doctor::with(['user', 'poliklinik'])
            ->where('is_active', true)
            ->limit(8)
            ->get();
        $articles = Article::published()
            ->with('author')
            ->latest('published_at')
            ->limit(3)
            ->get();

        // Jadwal per hari
        $jadwal = JadwalDokter::with(['doctor.user', 'poliklinik'])
            ->where('is_active', true)
            ->orderByRaw("FIELD(hari, 'senin','selasa','rabu','kamis','jumat','sabtu','minggu')")
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy('hari');

        return view('public.home', compact('banners', 'poliklinik', 'doctors', 'articles', 'jadwal'));
    }

    public function about()
    {
        return view('public.about');
    }

    public function services()
    {
        $poliklinik = Poliklinik::where('is_active', true)->orderBy('nama')->get();
        return view('public.services', compact('poliklinik'));
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'no_telp' => 'nullable|string|max:20',
            'subjek' => 'required|string|max:150',
            'pesan' => 'required|string|max:2000',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'subjek.required' => 'Subjek wajib diisi.',
            'pesan.required' => 'Pesan wajib diisi.',
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Terima kasih! Pesan Anda sudah kami terima.');
    }
}