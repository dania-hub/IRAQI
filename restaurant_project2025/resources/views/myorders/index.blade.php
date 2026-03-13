@extends('layouts.app')

@push('title')
  <title>طلباتي | مطعم مذاق الرافدين</title>
@endpush

@push('styles')
<style>
  .orders-hero {
    background: linear-gradient(rgba(15, 18, 24, 0.84), rgba(15, 18, 24, 0.94)), url('{{ asset("images/login_background.png") }}') center/cover;
    padding: 72px 0 36px;
    border-bottom: 3px solid var(--primary-gold);
    margin-bottom: 36px;
    color: #fff;
  }

  .orders-shell {
    padding-bottom: 56px;
  }

  .orders-lead {
    color: rgba(255,255,255,0.78);
    max-width: 700px;
    margin: 0;
    font-size: 1rem;
  }

  .summary-strip {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 16px;
    margin-top: 24px;
  }

  .summary-card {
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 18px;
    padding: 16px;
    backdrop-filter: blur(10px);
  }

  .summary-card .label {
    font-size: 0.8rem;
    color: rgba(255,255,255,0.70);
    margin-bottom: 6px;
  }

  .summary-card .value {
    font-size: 1.35rem;
    color: #fff;
    font-weight: 900;
  }

  .orders-panel {
    background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(248,248,248,0.96));
    border: 1px solid rgba(197, 160, 89, 0.14);
    border-radius: 24px;
    box-shadow: 0 18px 45px rgba(15, 18, 24, 0.10);
    overflow: hidden;
  }

  .orders-panel-header {
    padding: 22px 24px;
    border-bottom: 1px solid rgba(15, 18, 24, 0.08);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
  }

  .orders-panel-body {
    padding: 24px;
  }

  .orders-grid {
    display: grid;
    gap: 18px;
  }

  .order-card {
    display: block;
    text-decoration: none;
    color: inherit;
    border-radius: 22px;
    background: #fff;
    border: 1px solid rgba(15, 18, 24, 0.08);
    padding: 22px;
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
  }

  .order-card:hover {
    transform: translateY(-3px);
    border-color: rgba(197, 160, 89, 0.45);
    box-shadow: 0 18px 35px rgba(15, 18, 24, 0.08);
  }

  .order-card-top {
    display: flex;
    justify-content: space-between;
    gap: 18px;
    margin-bottom: 18px;
    align-items: flex-start;
  }

  .order-number {
    font-size: 1.15rem;
    font-weight: 900;
    color: var(--dark-bg);
    margin-bottom: 6px;
  }

  .order-date {
    color: #7b7b7b;
    font-size: 0.92rem;
  }

  .status-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 9px 14px;
    border-radius: 999px;
    font-size: 0.84rem;
    font-weight: 800;
    white-space: nowrap;
  }

  .status-pill.pending { background: rgba(255, 193, 7, 0.14); color: #a56b00; }
  .status-pill.processing { background: rgba(13, 110, 253, 0.12); color: #0a58ca; }
  .status-pill.shipped { background: rgba(13, 202, 240, 0.12); color: #087990; }
  .status-pill.delivered { background: rgba(25, 135, 84, 0.12); color: #146c43; }
  .status-pill.cancelled { background: rgba(220, 53, 69, 0.12); color: #b02a37; }

  .order-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
  }

  .order-stat {
    border-radius: 16px;
    padding: 14px 16px;
    background: #fafafa;
    border: 1px solid rgba(15, 18, 24, 0.06);
  }

  .order-stat .label {
    color: #7a7a7a;
    font-size: 0.8rem;
    margin-bottom: 4px;
  }

  .order-stat .value {
    color: var(--dark-bg);
    font-weight: 800;
  }

  .order-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-top: 18px;
    padding-top: 18px;
    border-top: 1px dashed rgba(15, 18, 24, 0.12);
  }

  .order-total {
    color: var(--primary-gold);
    font-weight: 900;
    font-size: 1.15rem;
  }

  .order-link-label {
    color: var(--dark-bg);
    font-weight: 700;
  }

  .empty-orders {
    text-align: center;
    padding: 56px 24px;
  }

  .empty-orders-icon {
    width: 96px;
    height: 96px;
    margin: 0 auto 22px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: var(--primary-gold);
    background: rgba(197, 160, 89, 0.10);
  }

  @media (max-width: 1199px) {
    .summary-strip {
      grid-template-columns: repeat(3, minmax(0, 1fr));
    }
  }

  @media (max-width: 991px) {
    .order-stats {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 767px) {
    .orders-hero {
      padding: 56px 0 28px;
    }

    .summary-strip {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .orders-panel-header,
    .orders-panel-body {
      padding: 18px;
    }

    .order-card {
      padding: 18px;
    }

    .order-card-top,
    .order-card-footer {
      flex-direction: column;
      align-items: stretch;
    }

    .order-stats {
      grid-template-columns: 1fr;
    }
  }
</style>
@endpush

@section('content')
<div class="orders-hero">
  <div class="container">
    <h1 style="font-weight: 900; color: var(--primary-gold); margin-bottom: 10px;">طلباتي</h1>
    <p class="orders-lead">
      متابعة جميع طلباتك في مكان واحد مع عرض أوضح للحالة، التاريخ، عدد العناصر، والإجمالي ضمن واجهة أنظف وأكثر أناقة.
    </p>

    <div class="summary-strip">
      <div class="summary-card">
        <div class="label">إجمالي الطلبات</div>
        <div class="value">{{ $summary['total'] }}</div>
      </div>
      <div class="summary-card">
        <div class="label">قيد الانتظار</div>
        <div class="value">{{ $summary['pending'] }}</div>
      </div>
      <div class="summary-card">
        <div class="label">قيد المعالجة</div>
        <div class="value">{{ $summary['processing'] }}</div>
      </div>
      <div class="summary-card">
        <div class="label">تم الشحن</div>
        <div class="value">{{ $summary['shipped'] }}</div>
      </div>
      <div class="summary-card">
        <div class="label">تم التسليم</div>
        <div class="value">{{ $summary['delivered'] }}</div>
      </div>
      <div class="summary-card">
        <div class="label">الطلبات الملغاة</div>
        <div class="value">{{ $summary['cancelled'] }}</div>
      </div>
    </div>
  </div>
</div>

<div class="container orders-shell">
  <div class="orders-panel">
    <div class="orders-panel-header">
      <div>
        <h2 style="margin: 0; color: var(--dark-bg); font-weight: 900; font-size: 1.25rem;">سجل الطلبات</h2>
        <p style="margin: 6px 0 0; color: #7a7a7a;">اضغط على أي طلب لعرض تفاصيله الكاملة.</p>
      </div>
      <span style="color: #7a7a7a; font-weight: 700;">{{ $orders->count() }} طلب</span>
    </div>

    <div class="orders-panel-body">
      @if($orders->count() > 0)
        <div class="orders-grid">
          @foreach($orders as $ord)
            @php
              $statusClass = match($ord->status) {
                  'pending' => 'pending',
                  'processing' => 'processing',
                  'shipped' => 'shipped',
                  'delivered' => 'delivered',
                  'cancelled' => 'cancelled',
                  default => 'pending',
              };

              $statusLabel = match($ord->status) {
                  'pending' => 'قيد الانتظار',
                  'processing' => 'قيد المعالجة',
                  'shipped' => 'تم الشحن',
                  'delivered' => 'تم التسليم',
                  'cancelled' => 'ملغي',
                  default => $ord->status,
              };
            @endphp

            <a href="{{ route('myorders.show', $ord) }}" class="order-card">
              <div class="order-card-top">
                <div>
                  <div class="order-number">طلب رقم #{{ $ord->id }}</div>
                  <div class="order-date">{{ $ord->order_date ? $ord->order_date->format('Y/m/d') : 'تاريخ غير متوفر' }}</div>
                </div>
                <span class="status-pill {{ $statusClass }}">{{ $statusLabel }}</span>
              </div>

              <div class="order-stats">
                <div class="order-stat">
                  <div class="label">الإجمالي</div>
                  <div class="value">{{ number_format($ord->total, 2) }} د.ل</div>
                </div>
                <div class="order-stat">
                  <div class="label">طريقة الدفع</div>
                  <div class="value">{{ $ord->payment_method ?? 'غير محددة' }}</div>
                </div>
                <div class="order-stat">
                  <div class="label">الضريبة</div>
                  <div class="value">{{ number_format($ord->tax ?? 0, 2) }} د.ل</div>
                </div>
                <div class="order-stat">
                  <div class="label">رقم الفاتورة</div>
                  <div class="value">{{ $ord->invoice_number ?? 'غير متوفر' }}</div>
                </div>
              </div>

              <div class="order-card-footer">
                <div class="order-link-label">عرض التفاصيل الكاملة</div>
                <div class="order-total">{{ number_format($ord->total, 2) }} د.ل</div>
              </div>
            </a>
          @endforeach
        </div>
      @else
        <div class="empty-orders">
          <div class="empty-orders-icon">
            <i class="fas fa-receipt"></i>
          </div>
          <h3 style="font-weight: 800; color: var(--dark-bg); margin-bottom: 10px;">لا توجد طلبات حتى الآن</h3>
          <p style="color: #7a7a7a; max-width: 520px; margin: 0 auto 22px;">عند تنفيذ أول طلب لك سيظهر هنا بسجل واضح ومنظم لتتمكن من مراجعته في أي وقت.</p>
          <a href="{{ route('menu') }}" class="btn btn-luxury px-4 py-2">تصفح المنيو</a>
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
