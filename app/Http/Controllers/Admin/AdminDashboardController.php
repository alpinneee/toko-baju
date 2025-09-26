<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Order;
use App\Models\User;
use App\Models\Message;
use App\Models\Product;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'posts' => Post::count(),
            'orders' => Order::count(),
            'users' => User::count(),
            'messages' => Message::count(),
            'products' => Product::count(),
        ];
        
        return view('admin.dashboard', compact('stats'));
    }
} 