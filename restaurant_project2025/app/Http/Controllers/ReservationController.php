<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    // عرض نموذج الحجز
    public function create()
    {
        return view('reservation');
    }

    // تخزين الحجز بعد التحقق من توفر الوقت
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'date'  => 'required|date',
            'time'  => 'required',
        ]);

        // تحقق من عدم وجود حجز في نفس الوقت والتاريخ
        $exists = Reservation::where('date', $request->date)
                             ->where('time', $request->time)
                             ->exists();

        if ($exists) {
            return back()->with('error', '❌ هذا الموعد محجوز مسبقًا، الرجاء اختيار وقت آخر.');
        }

        // حفظ الحجز
        Reservation::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'phone'     => $request->phone,
            'date'      => $request->date,
            'time'      => $request->time,
            'guests'    => $request->guests,
            'note'      => $request->note,
            'confirmed' => false,
        ]);

        return back()->with('success', '✅ تم إرسال طلب الحجز بنجاح! سنقوم بالتواصل معك قريبًا.');
    }
}
