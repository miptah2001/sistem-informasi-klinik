<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::orderBy('group')->orderBy('label')->get()->groupBy('group');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method', 'logo']);

        foreach ($data as $key => $value) {
            $setting = Setting::where('key', $key)->first();
            if ($setting) {
                // Skip empty value for image type (keep existing)
                if ($setting->type === 'image' && empty($value)) {
                    continue;
                }
                $setting->update(['value' => $value]);
            }
        }

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $request->validate([
                'logo' => 'image|mimes:jpg,jpeg,png|max:2048',
            ]);

            $logoSetting = Setting::where('key', 'clinic_logo')->first();
            if ($logoSetting && $logoSetting->value) {
                Storage::disk('public')->delete($logoSetting->value);
            }

            $path = $request->file('logo')->store('settings', 'public');
            $logoSetting->update(['value' => $path]);
        }

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}