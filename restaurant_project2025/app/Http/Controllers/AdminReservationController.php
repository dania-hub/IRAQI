<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Reservation;
use Illuminate\Http\Request;

class AdminReservationController extends Controller
{
    // عرض كل الحجوزات
    public function index()
    {if (Auth::check() && Auth::user()->role !== 'admin') {
    abort(403, 'Unauthorized');
}

        $reservations = Reservation::orderBy('date')->orderBy('time')->get();
        return view('admin.reservations', compact('reservations'));
    }

    // تأكيد الحجز
    public function confirm($id)
    {
        $res = Reservation::findOrFail($id);
        $res->confirmed = true;
        $res->save();

        return back()->with('success', 'تم تأكيد الحجز ✅');
    }

    // حذف الحجز
    public function destroy($id)
    {
        $res = Reservation::findOrFail($id);
        $res->delete();

        return back()->with('status', 'تم حذف الحجز ❌');
    }
}
