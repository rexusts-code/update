<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $methods = PaymentMethod::all();
        return view('pos.settings', compact('methods'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:cash,qris,ewallet,bank',
            'provider' => 'nullable|string|max:50',
            'account_number' => 'nullable|string|max:50',
            'account_name' => 'nullable|string|max:255',
            'qris_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['name', 'type', 'provider', 'account_number', 'account_name']);
        
        if ($request->hasFile('qris_image')) {
            $data['image_path'] = $request->file('qris_image')->store('qris', 'public');
        }

        PaymentMethod::create($data);

        return back()->with('success', 'Metode pembayaran berhasil ditambahkan');
    }

    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:cash,qris,ewallet,bank',
            'provider' => 'nullable|string|max:50',
            'account_number' => 'nullable|string|max:50',
            'account_name' => 'nullable|string|max:255',
            'qris_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['name', 'type', 'provider', 'account_number', 'account_name']);
        
        if ($request->hasFile('qris_image')) {
            if ($paymentMethod->image_path) {
                Storage::disk('public')->delete($paymentMethod->image_path);
            }
            $data['image_path'] = $request->file('qris_image')->store('qris', 'public');
        }

        $paymentMethod->update($data);

        return back()->with('success', 'Metode pembayaran berhasil diperbarui');
    }

    public function destroy(PaymentMethod $paymentMethod)
    {
        if ($paymentMethod->image_path) {
            Storage::disk('public')->delete($paymentMethod->image_path);
        }
        $paymentMethod->delete();
        return back()->with('success', 'Metode pembayaran berhasil dihapus');
    }

    public function toggleStatus(PaymentMethod $paymentMethod)
    {
        $paymentMethod->update(['is_active' => !$paymentMethod->is_active]);
        return back()->with('success', 'Status metode pembayaran berhasil diubah');
    }
}
