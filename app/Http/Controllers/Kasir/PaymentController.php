<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Registration;
use App\Services\PaymentService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $service) {}

    /**
     * List pembayaran pending & history
     */
    public function index(Request $request)
    {
        $query = Payment::with(['patient', 'registration.doctor.user', 'registration.poliklinik']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 'pending');
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        }

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn($qb) => $qb->where('no_invoice', 'like', "%$q%")
                ->orWhereHas('patient', fn($p) => 
                    $p->where('nama_lengkap', 'like', "%$q%")
                      ->orWhere('no_rm', 'like', "%$q%")));
        }

        $payments = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'pending' => Payment::where('status', 'pending')->count(),
            'paid_today' => Payment::where('status', 'paid')->whereDate('tanggal_bayar', today())->count(),
        ];

        return view('kasir.payments.index', compact('payments', 'stats'));
    }

    /**
     * Form proses pembayaran
     */
    public function process(Payment $payment)
    {
        if ($payment->status === 'paid') {
            return redirect()->route('kasir.payments.invoice', $payment)
                ->with('info', 'Pembayaran sudah lunas.');
        }

        $payment->load([
            'patient',
            'registration.poliklinik',
            'registration.doctor.user',
            'details',
        ]);

        return view('kasir.payments.process', compact('payment'));
    }

    /**
     * Simpan pembayaran
     */
    public function store(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'metode_bayar' => 'required|in:cash,debit,qris,transfer',
            'diskon' => 'nullable|numeric|min:0',
            'pajak' => 'nullable|numeric|min:0',
            'jumlah_bayar' => 'required|numeric|min:0',
            'catatan' => 'nullable|string|max:500',
        ], [
            'metode_bayar.required' => 'Metode bayar wajib dipilih.',
            'jumlah_bayar.required' => 'Jumlah bayar wajib diisi.',
            'jumlah_bayar.min' => 'Jumlah bayar tidak valid.',
        ]);

        try {
            $this->service->processPayment($payment, $validated);

            return redirect()
                ->route('kasir.payments.invoice', $payment)
                ->with('success', 'Pembayaran berhasil diproses.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Halaman invoice (setelah bayar)
     */
    public function invoice(Payment $payment)
    {
        $payment->load([
            'patient',
            'registration.poliklinik',
            'registration.doctor.user',
            'details',
            'kasir',
        ]);

        return view('kasir.payments.invoice', compact('payment'));
    }

    /**
     * Print invoice PDF A4
     */
    public function invoicePdf(Payment $payment)
    {
        $payment->load([
            'patient',
            'registration.poliklinik',
            'registration.doctor.user',
            'details',
            'kasir',
        ]);

        $pdf = Pdf::loadView('kasir.payments.invoice-pdf', compact('payment'));
        return $pdf->stream("Invoice-{$payment->no_invoice}.pdf");
    }

    /**
     * Print struk thermal 58mm/80mm
     */
    public function receipt(Payment $payment, Request $request)
    {
        $payment->load([
            'patient',
            'registration.poliklinik',
            'registration.doctor.user',
            'details',
            'kasir',
        ]);

        $size = $request->get('size', '80'); // 58 atau 80
        return view('kasir.payments.receipt', compact('payment', 'size'));
    }

    /**
     * Generate payment manual (jika belum otomatis)
     */
    public function generate(Registration $registration)
    {
        try {
            $payment = $this->service->generateForRegistration($registration);
            
            if (!$payment) {
                return back()->with('error', 'Rekam medis belum diisi. Tidak bisa generate invoice.');
            }

            return redirect()->route('kasir.payments.process', $payment)
                ->with('success', 'Invoice berhasil dibuat.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal generate invoice: ' . $e->getMessage());
        }
    }
}