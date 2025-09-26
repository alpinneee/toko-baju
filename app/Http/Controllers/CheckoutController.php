<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        // Hapus cart items yang produknya sudah tidak ada
        Cart::whereDoesntHave('product')->delete();

        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->whereHas('product')  // Hanya ambil cart yang produknya masih ada
            ->get();
        
        // Hitung grand total dengan pengecekan
        $grandTotal = $cartItems->sum(function($item) {
            return $item->product ? $item->product->price * 1.11 * $item->quantity : 0;
        });
        
        return view('checkout.index', compact('cartItems', 'grandTotal'));
    }

    public function checkout(Request $request) {
        // Validasi input
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'color-choice' => 'required|string',
            'size-choice' => 'required|string',
        ]);

        // Simpan data ke dalam sesi
        $orderDetails = [
            'nama_produk' => $request->nama_produk,
            'warna' => $request->input('color-choice'),
            'ukuran' => $request->input('size-choice'),
            'jumlah' => $request->input('quantity', 1)
        ];

        session(['orderDetails' => $orderDetails]);
        
        // Debugging - tambahkan ini sementara
        dd(session('orderDetails'));

        return redirect()->route('checkout.show');
    }

    public function handlePost($id)
    {
        $product = Product::findOrFail($id);
        return view('products.checkout', compact('product'));
    }

    public function show()
    {
        $products = Product::all(); // Tambahkan ini untuk mendefinisikan $products
        return view('products.checkout', compact('products'));
    }
}
