<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class MessageController extends Controller
{
    // عرض نموذج "تواصل معنا"
    public function create()
    {
        return view('contact'); // resources/views/contact.blade.php
    }

    // تخزين الرسالة
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email',
            'message' => 'required|string|max:2000',
        ]);

        Message::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'message' => $request->message,
        ]);

        return back()->with('success', '✅ تم إرسال رسالتك بنجاح!');
    }
}
