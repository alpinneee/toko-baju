<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use App\Models\Post;
use App\Models\Product; // Tambahkan ini untuk mengimpor model Product
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\Admin\AdminMessageController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FeedbackController;

Route::get('/', function () {
    return view('konten.home', ['title' => 'home page']);
});

Route::get('/belanja', [ProductController::class, 'index'])->name('belanja');

Route::get('/posts', function () {
    return view('konten.posts',['title' => 'blog','posts' => Post::all()]);
});

Route::get('/posts/{post:slug}', function(post $post){
    return view('konten.post', ['title' => 'Single Post', 'post' => $post]);
});

Route::get('/about', function () {
    return view('konten.about',['title' => 'about']);
});

Route::get('/contact', function () {
    return view('konten.contact',['title' => 'How can we help you?']);
});

Route::get('/location', function () {
    return view('konten.location',['title' => 'toko kami']);
});

Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');

Route::get('/admin/products/create', [AdminProductController::class, 'create'])->name('admin.products.create');

Route::post('/admin/products', [AdminProductController::class, 'store'])->name('admin.products.store');

Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

Route::get('/checkout/{id}', [OrderController::class, 'checkout'])->name('checkout');

Route::post('/order', [ProductController::class, 'storeOrder'])->name('order.store');

Route::get('/checkout', function () {
    return view('products.checkout');
})->name('checkout.show');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function() {
    return view('konten.home');
})->name('home');

Route::get('/l', function () {
    return view('konten.home');
})->middleware('auth');

Route::get('/home', function() {
    return view('home');
})->middleware('auth')->name('home');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::middleware('admin')->group(function () {
    Route::get('products/create', [ProductController::class, 'create'])->name('admin.products.create');
});

Route::get('/admin/products/create', function() {
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        return redirect('/')->with('error', 'Akses tidak diizinkan');
    }
    return app(ProductController::class)->create();
})->name('admin.products.create');

Route::post('/admin/products', [ProductController::class, 'store'])->name('admin.products.store');

Route::put('/admin/products/{id}', [ProductController::class, 'update'])->name('admin.products.update');

Route::delete('/admin/products/{id}', [ProductController::class, 'destroy'])->name('admin.products.destroy');

Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');

Route::post('/posts', [PostController::class, 'store'])->name('posts.store');

Route::get('/posts', [PostController::class, 'index'])->name('posts.index');

Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');

Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');

Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

Route::post('/checkout/{id}', [ProductController::class, 'checkout'])->name('checkout');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');
    
    // Blog routes
    Route::get('/blog', [AdminBlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/create', [AdminBlogController::class, 'create'])->name('blog.create');
    Route::post('/blog', [AdminBlogController::class, 'store'])->name('blog.store');
    Route::get('/blog/{post}/edit', [AdminBlogController::class, 'edit'])->name('blog.edit');
    Route::put('/blog/{post}', [AdminBlogController::class, 'update'])->name('blog.update');
    Route::delete('/blog/{post}', [AdminBlogController::class, 'destroy'])->name('blog.destroy');
    
    // Messages routes
    Route::get('/messages', [AdminMessageController::class, 'index'])->name('messages.index');
    Route::delete('/messages/{message}', [AdminMessageController::class, 'destroy'])->name('messages.destroy');
});

Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

Route::get('/products/{product}/checkout', [OrderController::class, 'checkout'])->name('products.checkout');

Route::middleware(['auth'])->group(function () {
    Route::resource('orders', OrderController::class)->only([
        'store', 'create', 'checkout'
    ]);
    Route::get('/orders/success', [OrderController::class, 'success'])->name('orders.success');
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('orders.my-orders');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback.index');
    Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('orders', AdminOrderController::class);
});

Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
Route::get('/admin/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
Route::get('/admin/products', [AdminProductController::class, 'index'])->name('admin.products.index');
Route::get('/admin/products/create', [AdminProductController::class, 'create'])->name('admin.products.create');
Route::post('/admin/products', [AdminProductController::class, 'store'])->name('admin.products.store');
Route::get('/admin/products/{product}/edit', [AdminProductController::class, 'edit'])->name('admin.products.edit');
Route::put('/admin/products/{product}', [AdminProductController::class, 'update'])->name('admin.products.update');
Route::delete('/admin/products/{product}', [AdminProductController::class, 'destroy'])->name('admin.products.destroy');

// Route admin tanpa middleware
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
});

// Route admin untuk messages
Route::prefix('admin')->name('admin.')->group(function () {
    Route::post('/messages', [AdminMessageController::class, 'store'])->name('messages.store');
});

// Route untuk menampilkan detail pesan
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/messages/{message}', [AdminMessageController::class, 'show'])->name('messages.show');
});

// Route untuk checkout
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');


