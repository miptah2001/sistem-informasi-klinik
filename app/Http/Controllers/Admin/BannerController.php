<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $banners = Banner::orderBy('urutan')->get();
        return view('admin.banners.index', compact('banners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.banners.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:4096',
            'link' => 'nullable|string|max:255',
            'urutan' => 'required|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if($request->hasFile('gambar')){
            $data['gambar'] = $request->file('gambar')->store('banners','public');
        }

        $data['is_active'] = $request->boolean('is_active', true);
        Banner::create($data);

        return redirect()->route('admin.banners.index')->with('success','Banner berhasil di tambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Banner $banner)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'link' => 'nullable|string|max:255',
            'urutan' => 'required|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if($request->hasFile('gambar')){
            if($banner->gambar) Storage::dick('public')->delete($banner->gambar);
            $data['gambar'] = $request->file('gambar')->store('banners','public');
        }
        $data['is_active'] = $request->boolean('is_active', true);

        $banner->update($data);

        return redirect()->route('admin.banners.index')->with('success','Banner berhsil diperbarui');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Banner $banner)
    {
        if($banner->gambar) Storage::disk('public')->delete($banner->gambar);
        $banner->delete();

        return redirect()->route('admin.banners.index')->with('success', 'Banner berhasil di hapus');
    }
}
