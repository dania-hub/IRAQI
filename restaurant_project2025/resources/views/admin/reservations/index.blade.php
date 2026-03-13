@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">📅 إدارة الحجوزات</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover">
        <thead class="table-dark text-center">
            <tr>
                <th>الاسم</th>
                <th>البريد</th>
                <th>الهاتف</th>
                <th>التاريخ</th>
                <th>الوقت</th>
                <th>الحالة</th>
                <th>الإجراء</th>
            </tr>
        </thead>
        <tbody class="text-center">
            @forelse ($reservations as $r)
                <tr>
                    <td>{{ $r->name }}</td>
                    <td>{{ $r->email }}</td>
                    <td>{{ $r->phone }}</td>
                    <td>{{ $r->date }}</td>
                    <td>{{ $r->time }}</td>
                    <td>
                        @if($r->confirmed)
                            <span class="badge bg-success">مؤكد</span>
                        @else
                            <span class="badge bg-warning text-dark">قيد الانتظار</span>
                        @endif
                    </td>
                    <td>
                        @if(!$r->confirmed)
                            <form action="{{ route('admin.reservations.confirm', $r->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-success btn-sm">✅ تأكيد</button>
                            </form>
                        @endif
                        <form action="{{ route('admin.reservations.delete', $r->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من حذف الحجز؟')">🗑️ حذف</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">لا توجد حجوزات حالياً</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
