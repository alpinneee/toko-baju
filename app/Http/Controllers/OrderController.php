<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\OrderItem;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'bank_tujuan' => 'required|string',
            'nama_pengirim' => 'required|string',
            'bukti_transfer' => 'required|image|max:2048',
            'total_amount' => 'required|numeric',
            'cart_items' => 'required|array',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string'
        ]);

        $buktiPath = $request->file('bukti_transfer')->store('bukti_transfer', 'public');
        
        $order = Order::create([
            'user_id' => Auth::id(),
            'bank_tujuan' => $validated['bank_tujuan'],
            'nama_pengirim' => $validated['nama_pengirim'],
            'bukti_transfer' => $buktiPath,
            'total_amount' => $validated['total_amount'],
            'status' => 'pending',
            'nama_pemesan' => Auth::user()->name,
            'email' => Auth::user()->email,
            'alamat' => $validated['alamat'] ?? null,
            'no_telepon' => $validated['no_telepon'] ?? null,
        ]);

        $cartItems = Cart::whereIn('id', $request->cart_items)
            ->whereHas('product')
            ->get();

        foreach($cartItems as $item) {
            if ($item->product) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                    'color' => $item->color,
                    'size' => $item->size
                ]);
            }
        }

        Cart::whereIn('id', $request->cart_items)->delete();

        return redirect()->route('orders.success')->with('message', 'Pesanan berhasil dibuat!');
    }

    public function index()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses tidak diizinkan');
        }

        $orders = Order::with(['orderItems.product', 'user'])->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())
                      ->with(['orderItems.product', 'user'])
                      ->latest()
                      ->get();
        return view('orders.my-orders', compact('orders'));
    }

    public function checkout($id)
    {
        $product = Product::findOrFail($id);
        
        $orderDetails = session('orderDetails', [
            'warna' => request('color-choice', '-'),
            'ukuran' => request('size-choice', '-'),
            'jumlah' => request('quantity', 1)
        ]);
        
        return view('products.checkout', compact('product', 'orderDetails'));
    }

    public function success()
    {
        $message = session('message', 'Pesanan Anda telah berhasil dibuat.');
        return view('orders.success', compact('message'));
    }
}