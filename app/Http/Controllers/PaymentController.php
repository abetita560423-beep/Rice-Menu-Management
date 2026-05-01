<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('order.user')->latest()->get();

        return view('payments.index', compact('payments'));
    }

    public function edit(Payment $payment)
    {
        $payment->load('order.user');

        return view('payments.edit', compact('payment'));
    }

    public function update(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'status' => ['required', 'in:Paid,Unpaid'],
        ]);

        $payment->update([
            'status' => $data['status'],
            'paid_at' => $data['status'] === 'Paid' ? now() : null,
        ]);

        return redirect()->route('payments.index')->with('success', 'Payment status updated successfully.');
    }
}
