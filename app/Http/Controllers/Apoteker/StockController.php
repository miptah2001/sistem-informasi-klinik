<?php

namespace App\Http\Controllers\Apoteker;

use App\Http\Controllers\Controller;
use App\Http\Requests\StockMovementRequest;
use App\Models\Medicine;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $query = Medicine::with('category');

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where('nama', 'like', "%$q%")->orWhere('kode', 'like', "%$q%");
        }
        if ($request->filled('filter')) {
            if ($request->filter === 'menipis') {
                $query->whereColumn('stok', '<=', 'stok_minimum')->where('stok', '>', 0);
            } elseif ($request->filter === 'habis') {
                $query->where('stok', 0);
            } elseif ($request->filter === 'expired') {
                $query->where('expired_date', '<', now());
            } elseif ($request->filter === 'expiring') {
                $query->whereBetween('expired_date', [now(), now()->addDays(30)]);
            }
        }

        $medicines = $query->orderBy('nama')->paginate(20)->withQueryString();

        // Statistik
        $stats = [
            'total_obat' => Medicine::count(),
            'menipis' => Medicine::whereColumn('stok', '<=', 'stok_minimum')->where('stok', '>', 0)->count(),
            'habis' => Medicine::where('stok', 0)->count(),
            'expired' => Medicine::where('expired_date', '<', now())->count(),
        ];

        return view('apoteker.stock.index', compact('medicines', 'stats'));
    }

    public function movements(Request $request)
    {
        $query = StockMovement::with(['medicine', 'user']);

        if ($request->filled('tipe')) $query->where('tipe', $request->tipe);
        if ($request->filled('search')) {
            $q = $request->search;
            $query->whereHas('medicine', fn($m) => $m->where('nama', 'like', "%$q%"));
        }

        $movements = $query->latest()->paginate(30)->withQueryString();
        return view('apoteker.stock.movements', compact('movements'));
    }

    public function store(StockMovementRequest $request)
    {
        $data = $request->validated();
        $medicine = Medicine::findOrFail($data['medicine_id']);

        // Validasi stok untuk tipe out
        if ($data['tipe'] === 'out' && $medicine->stok < $data['jumlah']) {
            return back()->withInput()->with('error', "Stok {$medicine->nama} tidak mencukupi. Tersedia: {$medicine->stok}");
        }

        DB::transaction(function () use ($data, $medicine) {
            if ($data['tipe'] === 'in') {
                $medicine->addStock($data['jumlah'], $data['keterangan'] ?? 'Stok masuk');
            } elseif ($data['tipe'] === 'out') {
                $medicine->reduceStock($data['jumlah'], $data['keterangan'] ?? 'Stok keluar');
            } else {
                // adjust = set stok langsung
                $stokSebelum = $medicine->stok;
                $medicine->update(['stok' => $data['jumlah']]);
                StockMovement::create([
                    'medicine_id' => $medicine->id,
                    'tipe' => 'adjust',
                    'jumlah' => abs($data['jumlah'] - $stokSebelum),
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $data['jumlah'],
                    'keterangan' => $data['keterangan'] ?? 'Penyesuaian stok',
                    'user_id' => auth()->id(),
                ]);
            }
        });

        return redirect()->route('apoteker.stock.index')
            ->with('success', 'Stock movement berhasil dicatat.');
    }
}