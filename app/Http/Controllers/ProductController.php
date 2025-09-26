<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{   
    public function index(Request $request)
    {
        $query = Product::query();
        $isSearching = $request->has('search') && !empty($request->search);
        
        // Search functionality
        if ($isSearching) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }
        
        // Filter berdasarkan kategori
        switch ($request->category) {
            case 'terbaru':
                $query->where('created_at', '>=', now()->subDays(7));
                break;
            case 'terlaris':
                $query->withCount('orderItems')
                      ->orderBy('order_items_count', 'desc');
                break;
            default:
                $query->latest();
                break;
        }
        
        $products = $query->get();
        $activeCategory = $request->category ?? 'semua';
        
        // Jika sedang mencari dan tidak ada hasil
        if ($products->isEmpty() && $isSearching) {
            return view('konten.belanja', [
                'products' => Product::latest()->get(), // Tampilkan semua produk
                'activeCategory' => $activeCategory,
                'noResults' => true,
                'searchTerm' => $request->search,
                'showAllProducts' => true
            ]);
        }
        
        return view('konten.belanja', [
            'products' => $products,
            'activeCategory' => $activeCategory,
            'isSearching' => $isSearching
        ]);
    }

    public function create()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses tidak diizinkan');
        }
        
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'image1' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image2' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image3' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image4' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'deskripsi' => 'required|string|max:1000',
        ]);

        // Simpan gambar
        $imagePath1 = $request->file('image1')->store('images', 'public');
        $imagePath2 = $request->file('image2')->store('images', 'public');
        $imagePath3 = $request->file('image3')->store('images', 'public');
        $imagePath4 = $request->file('image4')->store('images', 'public');

        // Buat produk baru
        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'image1' => $imagePath1,
            'image2' => $imagePath2,
            'image3' => $imagePath3,
            'image4' => $imagePath4,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    // Menampilkan detail produk
    public function show($id)
    {
        $product = Product::findOrFail($id); // Ambil produk berdasarkan ID
        return view('products.show', compact('product')); // Kirim variabel $product ke tampilan
    }

    // Menampilkan halaman checkout
    public function checkout($id)
    {
        $product = Product::findOrFail($id);
        
        // Simpan ke session
        session([
            'orderDetails' => [
                'warna' => request('color-choice', '-'),
                'ukuran' => request('size-choice', '-'),
                'jumlah' => request('quantity', 1)
            ]
        ]);

        // Debug session
        // dd(session('orderDetails'));
        
        return view('products.checkout', compact('product'));
    }

    public function storeOrder(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'color' => 'required|string',
            'size' => 'required|string',
        ]);

        // Logika untuk menyimpan order
        // Misalnya, Anda bisa membuat model Order dan menyimpan data di sana
        $order = new Order(); // Pastikan Anda memiliki model Order
        $order->product_id = $request->product_id;
        $order->quantity = $request->quantity;
        $order->color = $request->color; // Simpan warna
        $order->size = $request->size;   // Simpan ukuran
        $order->save();

        return redirect()->route('products.index')->with('success', 'Pembelian berhasil!');
    }

    public function update(Request $request, $id)
    {
        // Validasi data masukan
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
        ]);

        // Temukan produk berdasarkan ID dan perbarui
        $product = Product::findOrFail($id);
        $product->update($validatedData);

        // Redirect ke halaman sebelumnya dengan pesan sukses
        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        try {
            $product->delete();
            return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus produk');
        }
    }

    public function processOrder(Request $request, Product $product)
    {
        // Simpan ke session
        $orderDetails = [
            'warna' => request('color-choice', '-'),
            'ukuran' => request('size-choice', '-'),
            'jumlah' => request('quantity', 1)
        ];

        // Tambahkan ke session
        session([
            'orderDetails' => $orderDetails
        ]);

        // Redirect ke halaman checkout
        return redirect()->route('products.checkout', $product->id);
    }
}
