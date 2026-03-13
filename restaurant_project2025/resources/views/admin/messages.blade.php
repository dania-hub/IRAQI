@php
    use App\Models\Message;

    // جلب الرسائل وترتيبها حديثاً
    $messages = Message::latest()->get();

    // إحصائيات
    $totalCount = $messages->count();
    $unreadCount = $messages->where('is_read', false)->count();
    $readCount = $messages->where('is_read', true)->count();
@endphp

@extends('layouts.admin')

@push('styles')
<style>
    .msg-card-table {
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
        min-width: 80px;
    }
    .status-unread { background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2); }
    .status-read { background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2); }
    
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
    .btn-read { background: var(--primary-gold); color: #000; }
    .btn-read:hover { transform: translateY(-2px); opacity: 0.9; }
    .btn-delete { background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2); }
    .btn-delete:hover { background: #ef4444; color: #fff; }

    .message-text {
        max-width: 400px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        cursor: help;
        color: #cbd5e1;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h2 class="fw-bold mb-2">📨 رسائل الزبائن</h2>
            <p class="text-muted mb-0">تواصل مباشر مع عملائك وطلبات الاستفسار</p>
        </div>
        <div class="d-flex gap-3">
             <div class="stat-mini-card">
                <div class="small text-muted mb-1">الإجمالي</div>
                <div class="h5 fw-bold text-white mb-0">{{ $totalCount }}</div>
             </div>
             <div class="stat-mini-card">
                <div class="small text-muted mb-1">غير مقروء</div>
                <div class="h5 fw-bold text-danger mb-0">{{ $unreadCount }}</div>
             </div>
             <div class="stat-mini-card">
                <div class="small text-muted mb-1">تمت القراءة</div>
                <div class="h5 fw-bold text-success mb-0">{{ $readCount }}</div>
             </div>
        </div>
    </div>

    <div class="filter-section">
        <div class="row g-4 align-items-center">
            <div class="col-lg-8">
                <input type="text" id="msgSearch" class="form-control form-control-custom" placeholder="بحث بالاسم، البريد الإلكتروني، أو محتوى الرسالة...">
            </div>
            <div class="col-lg-4">
                <select id="msgStatus" onchange="filterMessages()" class="form-select form-control-custom">
                    <option value="all">كل الرسائل</option>
                    <option value="unread">غير المقروءة</option>
                    <option value="read">المقروءة</option>
                </select>
            </div>
        </div>
    </div>

    <div class="msg-card-table shadow-lg">
        <div class="table-responsive">
            <table id="messagesTable" class="table table-custom">
                <thead>
                    <tr>
                        <th>المرسل</th>
                        <th>البريد الإلكتروني</th>
                        <th>محتوى الرسالة</th>
                        <th>الحالة</th>
                        <th class="text-center">إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($messages as $msg)
                        <tr data-status="{{ $msg->is_read ? 'read' : 'unread' }}" 
                            data-search="{{ strtolower($msg->name . ' ' . $msg->email . ' ' . $msg->message) }}">
                            <td>
                                <div class="fw-bold  fs-6">{{ $msg->name }}</div>
                            </td>
                            <td>
                                <div class="text-muted small">{{ $msg->email }}</div>
                            </td>
                            <td>
                                <div class="message-text small" title="{{ $msg->message }}">
                                    {{ $msg->message }}
                                </div>
                            </td>
                            <td>
                                @if(!$msg->is_read)
                                    <span class="status-badge status-unread">جديدة</span>
                                @else
                                    <span class="status-badge status-read">مقروءة</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-2 justify-content-center">
                                    @if(!$msg->is_read)
                                        <form action="{{ route('admin.messages.read', $msg->id) }}" method="POST">
                                            @csrf
                                            <button class="btn-action btn-read">
                                                <i class="fas fa-envelope-open"></i> تحديد كمقروءة
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.messages.delete', $msg->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذه الرسالة؟')" class="m-0">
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
                            <td colspan="5" class="text-center py-5 text-muted">لا توجد رسائل حالياً</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function filterMessages() {
        const searchText = document.getElementById('msgSearch').value.toLowerCase();
        const selectedStatus = document.getElementById('msgStatus').value;

        document.querySelectorAll('#messagesTable tbody tr').forEach(row => {
            if(row.cells.length < 2) return;
            
            const matchesSearch = row.getAttribute('data-search').includes(searchText);
            const matchesStatus = selectedStatus === 'all' || row.getAttribute('data-status') === selectedStatus;

            row.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
        });
    }

    document.getElementById('msgSearch').addEventListener('keyup', filterMessages);
</script>
@endsection
