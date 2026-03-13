<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
class AdminMessageController extends Controller
{
    // عرض كل الرسائل
    public function index()
    {
        if (Auth::check() && Auth::user()->role !== 'admin') {
    abort(403, 'Unauthorized');
}

        $messages = Message::orderBy('created_at', 'desc')->get();
        return view('admin.messages', compact('messages'));
    }

    // تحديث الرسالة إلى مقروءة (is_read = true)
    public function markAsRead($id)
    {
        $msg = Message::findOrFail($id);
        $msg->is_read = true;
        $msg->save();

        return back()->with('success', 'تمت قراءة الرسالة');
    }

    // حذف الرسالة أو أرشفتها
    public function destroy($id)
    {
        $msg = Message::findOrFail($id);
        $msg->delete();

        return back()->with('status', 'تم حذف الرسالة');
    }
}