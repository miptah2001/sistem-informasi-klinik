<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PatientRequest;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::query();

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $patients = $query->orderByDesc('id')->paginate(15)->withQueryString();

        return view('admin.patients.index', compact('patients'));
    }

    public function create()
    {
        return view('admin.patients.create');
    }

    public function store(PatientRequest $request)
    {
        $data = $request->validated();
        $data['no_rm'] = Patient::generateNoRm();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('patients', 'public');
        }

        $patient = Patient::create($data);

        return redirect()
            ->route('admin.patients.show', $patient)
            ->with('success', "Pasien {$patient->nama_lengkap} berhasil ditambahkan dengan No. RM: {$patient->no_rm}");
    }

    public function show(Patient $patient)
    {
        // Nanti di Modul 5 akan di-load registrations
        $patient->load(['registrations' => fn($q) => $q->latest()->limit(10)]);
        return view('admin.patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('admin.patients.edit', compact('patient'));
    }

    public function update(PatientRequest $request, Patient $patient)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            if ($patient->photo) {
                Storage::disk('public')->delete($patient->photo);
            }
            $data['photo'] = $request->file('photo')->store('patients', 'public');
        }

        $patient->update($data);

        return redirect()
            ->route('admin.patients.show', $patient)
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Patient $patient)
    {
        if ($patient->photo) {
            Storage::disk('public')->delete($patient->photo);
        }

        $patient->delete();

        return redirect()
            ->route('admin.patients.index')
            ->with('success', 'Data pasien berhasil dihapus.');
    }
}