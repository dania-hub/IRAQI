@php
    use Illuminate\Support\Carbon;

    $totalCount = $orders->count();
    $processingCount = $orders->where('status', 'processing')->count();
    $shippedCount = $orders->where('status', 'on_delivery')->count();
    $deliveredCount = $orders->where('status', 'delivered')->count();
@endphp

@extends('layouts.admin')

@push('styles')
<style>
    .order-card-table {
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
        color: #062853;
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
        border-bottom: 1px solid rgba(145, 140, 140, 0.621);
        vertical-align: middle;
        text-align: right;
    }
    .status-badge {
        padding: 8px 16px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 700;
        display: inline-block;
        text-align: center;
        min-width: 110px;
    }
    .status-processing { background: rgba(245, 158, 11, 0.1); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.2); }
    .status-on_delivery { background: rgba(59, 130, 246, 0.1); color: #3b82f6; border: 1px solid rgba(59, 130, 246, 0.2); }
    .status-delivered { background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2); }
    
    .filter-section {
        background: var(--card-bg);
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 30px;
        border: 1px solid rgba(197, 160, 89, 0.05);
    }
    .form-control-custom {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(4, 0, 0, 0.707);
        color: #000000 !important;
        border-radius: 12px;
        padding: 12px 18px;
    }
    .btn-action {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
        border: 1px solid rgba(255, 255, 255, 0.05);
        background: rgba(255, 255, 255, 0.03);
    }
    .btn-view { color: var(--primary-gold); }
    .btn-view:hover { background: var(--primary-gold); color: #000; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h2 class="fw-bold mb-2">📦 إدارة الطلبات</h2>
            <p class="text-muted mb-0">تحكم كامل في تدفق الطلبات والمعالجة</p>
        </div>
        <div class="d-flex gap-3">
             <div class="stat-mini-card">
                <div class="small text-muted mb-1">الإجمالي</div>
                <div class="h5 fw-bold text-white mb-0">{{ $totalCount }}</div>
             </div>
             <div class="stat-mini-card">
                <div class="small text-muted mb-1">قيد المعالجة</div>
                <div class="h5 fw-bold text-warning mb-0">{{ $processingCount }}</div>
             </div>
             <div class="stat-mini-card">
                <div class="small text-muted mb-1">تم التسليم</div>
                <div class="h5 fw-bold text-success mb-0">{{ $deliveredCount }}</div>
             </div>
        </div>
    </div>

    <div class="filter-section">
        <div class="row g-4 align-items-center">
            <div class="col-lg-4">
                <input type="text" id="orderSearch" class="form-control form-control-custom" placeholder="بحث باسم العميل أو رقم الطلب...">
            </div>
            <div class="col-lg-2">
                <input type="date" id="searchDate" onchange="filterOrders()" class="form-control form-control-custom">
            </div>
            <div class="col-lg-3">
                <select id="bulkStatus" class="form-select form-control-custom">
                    <option value="">تحديث الحالة للمحدد...</option>
                    @foreach($allStatuses as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                 </select>
            </div>
            <div class="col-lg-3">
                <button onclick="bulkUpdateStatus()" class="btn btn-warning w-100 fw-bold py-3" style="background: var(--primary-gold); border: none; color: #000; border-radius: 12px;">تحديث المحدد</button>
            </div>
        </div>
    </div>

    <div class="order-card-table shadow-lg">
        <div class="table-responsive">
            <table id="ordersTable" class="table table-custom">
                <thead>
                    <tr>
                        <th style="width: 60px; text-align: center;"><input type="checkbox" id="selectAll" class="form-check-input"></th>
                        <th>المعرف</th>
                        <th>العميل</th>
                        <th>التاريخ</th>
                        <th>المبلغ</th>
                        <th>الحالة</th>
                        <th class="text-center">إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        @php
                            $dateObj = $order->order_date ? Carbon::parse($order->order_date) : $order->created_at;
                            $customerName = optional($order->user)->name ?? 'زائر خارجي';
                        @endphp
                        <tr data-date="{{ $dateObj->format('Y-m-d') }}" data-search="{{ strtolower(($order->order_number ?? $order->id) . ' ' . $customerName) }}">
                            <td class="text-center">
                                <input type="checkbox" class="order-checkbox form-check-input" value="{{ $order->id }}">
                            </td>
                            <td class="fw-bold ">#{{ $order->order_number ?? $order->id }}</td>
                            <td>
                                <div class="fw-bold ">{{ $customerName }}</div>
                                <div class="small text-muted">{{ optional($order->user)->email }}</div>
                            </td>
                            <td>
                                <div >{{ $dateObj->format('Y-m-d') }}</div>
                                <div class="small text-muted">{{ $dateObj->format('H:i') }}</div>
                            </td>
                            <td class="fw-bold ">{{ number_format($order->amount ?? $order->total, 0) }} د.ع</td>
                            <td>
                                <span class="status-badge status-{{ $order->status }}">
                                    {{ $allStatuses[$order->status] ?? $order->status }}
                                </span>
                            </td>
                            <td class="text-center">
                                <button onclick="alert('جاري التحميل...')" class="btn-action btn-view">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">لا توجد طلبات حالياً</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function filterOrders() {
        const searchText = document.getElementById('orderSearch').value.toLowerCase();
        const selectedDate = document.getElementById('searchDate').value;
        document.querySelectorAll('#ordersTable tbody tr').forEach(row => {
            if(row.cells.length < 2) return;
            const matchesSearch = row.getAttribute('data-search').includes(searchText);
            const matchesDate = !selectedDate || row.getAttribute('data-date') === selectedDate;
            row.style.display = (matchesSearch && matchesDate) ? '' : 'none';
        });
    }
    document.getElementById('orderSearch').addEventListener('keyup', filterOrders);
    document.getElementById('selectAll').addEventListener('change', function() {
        document.querySelectorAll('.order-checkbox').forEach(cb => cb.checked = this.checked);
    });
    function bulkUpdateStatus() {
        const status = document.getElementById('bulkStatus').value;
        const checked = document.querySelectorAll('.order-checkbox:checked');
        if (!status || !checked.length) return alert('اختر طلبات وحالة أولاً');
        const ids = Array.from(checked).map(cb => cb.value);
        fetch("{{ route('orders.bulkUpdate') }}", {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json', 
                'X-CSRF-TOKEN': '{{ csrf_token() }}' 
            },
            body: JSON.stringify({ order_ids: ids, status: status })
        }).then(res => res.json())
        .then(() => window.location.reload())
        .catch(err => alert('حدث خطأ أثناء التحديث'));
    }
</script>
@endsection
