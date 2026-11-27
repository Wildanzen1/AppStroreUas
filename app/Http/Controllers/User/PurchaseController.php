<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PurchaseController extends Controller
{
    // Buat transaksi berstatus pending
    public function store(Request $request, Application $application)
    {
        abort_unless($application->status === 'published', 404);

        $user = $request->user();

        if ($user->ownsApplication($application)) {
            return back()->with('success', 'Kamu sudah memiliki aplikasi ini.');
        }

        Purchase::firstOrCreate(
            [
                'user_id' => $user->id,
                'application_id' => $application->id,
                'status' => 'pending',
            ],
            [
                'order_id' => 'ORD-' . strtoupper(Str::random(10)),
                'gross_amount' => $application->price,
            ]
        );

        return redirect()->route('applications.show', $application->slug)
            ->with('success', 'Pesanan dibuat. Silakan lanjutkan pembayaran.');
    }

    // Pembayaran SIMULASI (nanti bisa diganti Midtrans)
    public function pay(Request $request, Purchase $purchase)
    {
        abort_unless($purchase->user_id === $request->user()->id, 403);

        if ($purchase->status === 'pending') {
            $purchase->update([
                'status' => 'paid',
                'payment_type' => 'simulasi',
                'transaction_id' => 'SIM-' . strtoupper(Str::random(12)),
                'paid_at' => now(),
            ]);
        }

        return redirect()->route('applications.show', $purchase->application->slug)
            ->with('success', 'Pembayaran berhasil. Aplikasi sudah bisa diunduh.');
    }
}