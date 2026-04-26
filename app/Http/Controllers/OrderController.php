<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // 1. CEK: Apakah yang akses adalah Admin (Backend) atau User (Frontend)
        // Kita cek berdasarkan nama rutenya
        if ($request->routeIs('Backend.*')) {
            // CODINGAN UNTUK ADMIN
            return Inertia::render('Backend/Order/Index', [
                'orders' => Order::with('user')->latest()->get()
            ]);
        }

        // CODINGAN UNTUK FRONTEND (USER)
        $orders = Order::with('orderItems.product')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return Inertia::render('Frontend/Riwayat', [
            'orders' => $orders
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Pastikan relasi 'orderItems.product' sudah sesuai dengan fungsi di Model Order
        $order = Order::with(['user', 'orderItems.product'])->findOrFail($id);

        // Jika rute backend, tampilkan halaman admin
        if (request()->routeIs('Backend.*')) {
            return Inertia::render('Backend/Order/Show', [
                'order' => $order
            ]);
        }

        // Jika suatu saat lo butuh detail order di frontend, bisa taruh di sini
        return inertia('Frontend/OrderDetail', ['order' => $order]);
    }

    /**
     * Show the form for editing the specified resource (Hanya Admin).
     */
    public function edit(string $id)
    {
        $order = Order::with('user')->findOrFail($id);

        return Inertia::render('Backend/Order/Edit', [
            'order' => $order
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        // Validasi status
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled'
        ]);

        $order->update(['status' => $request->status]);

        // Redirect balik ke index order admin
        return redirect()->route('Backend.Order.index')->with('success', 'Status order customer berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        // Logika hapus jika diperlukan
        $order->delete();
        return back()->with('success', 'Order berhasil dihapus');
    }
}
