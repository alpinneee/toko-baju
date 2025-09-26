<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'pesan' => 'required|string'
        ]);

        Message::create($validated);

        return redirect()->back()->with('success', 'Pesan berhasil dikirim!');
    }
}
