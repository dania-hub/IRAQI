@php
    use App\Models\Reservation;
    use Illuminate\Support\Carbon;

    // جلب الحجوزات وترتيبها حديثاً
    $reservations = Reservation::latest()->get();

    // إحصائيات
    $totalCount = $reservations->count();
    $confirmedCount = $reservations->where('confirmed', true)->count();
    $unconfirmedCount = $reservations->where('confirmed', false)->count();
@endphp

@extends('layouts.admin')

@push('styles')
<style>
    .res-card-table {
        background: var(--card-bg);
        border: 1px solid rgba(197, 160, 89, 0.1);
        border-radius: 20px;
        padding: 0;
        transition: all 0.3s ease;
        overflow: hidden;
    }
    .stat-mini-card {
        background: rgba(197, 160, 89, 0.05);
        border-radius: 15px;
        padding: 12px 20px;
        text-align: center;
        border: 1px solid rgba(197, 160, 89, 0.1);
        min-width: 120px;
    }
    .table-custom {
        color: #e2e8f0;
        margin-bottom: 0;
    }
    .table-custom thead th {
        background: rgba(255, 255, 255, 0.02);
        color: var(--text-gray);
        font-weight: 700;
        padding: 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        text-align: right;
    }
    .table-custom tbody td {
        padding: 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.02);
        vertical-align: middle;
        text-align: right;
    }
    .status-badge {
        padding: 6px 12px;
        border-radius: 10px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-block;
        text-align: center;
        min-width: 90px;
    }
    .status-confirmed { background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2); }
    .status-pending { background: rgba(245, 158, 11, 0.1); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.2); }
    
    .filter-section {
        background: var(--card-bg);
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 30px;
        border: 1px solid rgba(197, 160, 89, 0.05);
    }
    .form-control-custom {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #fff !important;
        border-radius: 12px;
        padding: 12px 18px;
    }
    .btn-action {
        padding: 8px 16px;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        transition: 0.2s;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .btn-confirm { background: var(--primary-gold); color: #000; }
    .btn-confirm:hover { transform: translateY(-2px); opacity: 0.9; }
    .btn-delete { background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2); }
    .btn-delete:hover { background: #ef4444; color: #fff; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h2 class="fw-bold mb-2">📅 إدارة الحجوزات</h2>
            <p class="text-muted mb-0">تنظيم مواعيد الطاولات وطلبات الحجز</p>
        </div>
        <div class="d-flex gap-3">
             <div class="stat-mini-card">
                <div class="small text-muted mb-1">الإجمالي</div>
                <div class="h5 fw-bold text-white mb-0">{{ $totalCount }}</div>
             </div>
             <div class="stat-mini-card">
                <div class="small text-muted mb-1">بانتظار التأكيد</div>
                <div class="h5 fw-bold text-warning mb-0">{{ $unconfirmedCount }}</div>
             </div>
             <div class="stat-mini-card">
                <div class="small text-muted mb-1">مؤكدة</div>
                <div class="h5 fw-bold text-success mb-0">{{ $confirmedCount }}</div>
             </div>
        </div>
    </div>

    <div class="filter-section">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <input type="text" id="resSearch" class="form-control form-control-custom" placeholder="بحث بالاسم، البريد، أو الهاتف...">
            </div>
            <div class="col-lg-3">
                <input type="date" id="resDate" onchange="filterReservations()" class="form-control form-control-custom">
            </div>
            <div class="col-lg-3">
                <select id="resStatus" onchange="filterReservations()" class="form-select form-control-custom">
                    <option value="all">كل الحالات</option>
                    <option value="confirmed">مؤكدة</option>
                    <option value="pending">بانتظار التأكيد</option>
                </select>
            </div>
        </div>
    </div>

    <div class="res-card-table shadow-lg">
        <div class="table-responsive">
            <table id="reservationsTable" class="table table-custom">
                <thead>
                    <tr>
                        <th>العميل</th>
                        <th>التفاصيل</th>
                        <th>الموعد</th>
                        <th class="text-center">الضيوف</th>
                        <th>الحالة</th>
                        <th class="text-center">إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservations as $res)
                        <tr data-status="{{ $res->confirmed ? 'confirmed' : 'pending' }}" 
                            data-date="{{ $res->date }}" 
                            data-search="{{ strtolower($res->name . ' ' . $res->email . ' ' . $res->phone) }}">
                            <td>
                                <div class="fw-bold text-white">{{ $res->name }}</div>
                                <div class="small text-muted">{{ $res->phone }}</div>
                            </td>
                            <td>
                                <div class="text-white small">{{ $res->email }}</div>
                                <div class="small text-muted italic" title="{{ $res->note }}">{{ \Illuminate\Support\Str::limit($res->note, 30) }}</div>
                            </td>
                            <td>
                                <div class="text-white">{{ $res->date }}</div>
                                <div class="small text-muted">{{ $res->time }}</div>
                            </td>
                            <td class="text-center fw-bold text-white">
                                <span class="badge rounded-pill bg-dark border border-secondary px-3 py-2">{{ $res->guests }}</span>
                            </td>
                            <td>
                                @if($res->confirmed)
                                    <span class="status-badge status-confirmed">مؤكد</span>
                                @else
                                    <span class="status-badge status-pending">قيد الانتظار</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-2 justify-content-center">
                                    @if(!$res->confirmed)
                                        <form action="{{ route('admin.reservations.confirm', $res->id) }}" method="POST">
                                            @csrf
                                            <button class="btn-action btn-confirm">
                                                <i class="fas fa-check"></i> تأكيد
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.reservations.delete', $res->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn-action btn-delete">
                                            <i class="fas fa-trash-alt"></i> حذف
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">لا توجد حجوزات حالياً</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function filterReservations() {
        const searchText = document.getElementById('resSearch').value.toLowerCase();
        const selectedDate = document.getElementById('resDate').value;
        const selectedStatus = document.getElementById('resStatus').value;

        document.querySelectorAll('#reservationsTable tbody tr').forEach(row => {
            if(row.cells.length < 2) return;
            
            const matchesSearch = row.getAttribute('data-search').includes(searchText);
            const matchesDate = !selectedDate || row.getAttribute('data-date') === selectedDate;
            const matchesStatus = selectedStatus === 'all' || row.getAttribute('data-status') === selectedStatus;

            row.style.display = (matchesSearch && matchesDate && matchesStatus) ? '' : 'none';
        });
    }

    document.getElementById('resSearch').addEventListener('keyup', filterReservations);
</script>
@endsection
