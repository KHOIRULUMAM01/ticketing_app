<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentType;
use Illuminate\Http\Request;

class PaymentTypeController extends Controller
{
    public function index()
    {
        $paymentTypes = PaymentType::latest()->get();
        return view('admin.payment.index', compact('paymentTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:payment_types,name',
        ]);

        PaymentType::create($request->only('name'));

        return back()->with('success', 'Tipe pembayaran berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:payment_types,name,' . $id,
        ]);

        $payment = PaymentType::findOrFail($id);
        $payment->update($request->only('name'));

        return back()->with('success', 'Tipe pembayaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        PaymentType::destroy($id);

        return back()->with('success', 'Tipe pembayaran berhasil dihapus.');
    }
}

