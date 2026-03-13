@extends('layouts.app')

@push('title')
  <title>تفاصيل الطلب #{{ $order->id }} | مطعم مذاق الرافدين</title>
@endpush

@push('styles')
<style>
  .order-hero {
    background: linear-gradient(rgba(15, 18, 24, 0.84), rgba(15, 18, 24, 0.94)), url('{{ asset("images/login_background.png") }}') center/cover;
    padding: 72px 0 36px;
    border-bottom: 3px solid var(--primary-gold);
    margin-bottom: 36px;
    color: #fff;
  }

  .order-shell {
    padding-bottom: 56px;
  }

  .lux-card {
    background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(248,248,248,0.96));
    border: 1px solid rgba(197, 160, 89, 0.14);
    border-radius: 24px;
    box-shadow: 0 18px 45px rgba(15, 18, 24, 0.10);
    overflow: hidden;
  }

  .lux-card-header {
    padding: 20px 24px;
    border-bottom: 1px solid rgba(15, 18, 24, 0.08);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }

  .lux-card-body {
    padding: 24px;
  }

  .status-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border-radius: 999px;
    font-size: 0.92rem;
    font-weight: 800;
  }

  .status-pill.pending { background: rgba(255, 193, 7, 0.14); color: #a56b00; }
  .status-pill.processing { background: rgba(13, 110, 253, 0.12); color: #0a58ca; }
  .status-pill.shipped { background: rgba(13, 202, 240, 0.12); color: #087990; }
  .status-pill.delivered { background: rgba(25, 135, 84, 0.12); color: #146c43; }
  .status-pill.cancelled { background: rgba(220, 53, 69, 0.12); color: #b02a37; }

  .hero-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
    margin-top: 16px;
  }

  .hero-meta-item {
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 16px;
    padding: 12px 16px;
    min-width: 150px;
    backdrop-filter: blur(10px);
  }

  .hero-meta-item .label {
    color: rgba(255,255,255,0.70);
    font-size: 0.8rem;
    margin-bottom: 4px;
  }

  .hero-meta-item .value {
    color: #fff;
    font-weight: 800;
  }

  .summary-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
  }

  .summary-box {
    border-radius: 18px;
    padding: 18px;
    background: #fff;
    border: 1px solid rgba(15, 18, 24, 0.07);
  }

  .summary-box .label {
    color: #7a7a7a;
    font-size: 0.85rem;
    margin-bottom: 6px;
  }

  .summary-box .value {
    color: var(--dark-bg);
    font-size: 1.15rem;
    font-weight: 800;
  }

  .money-highlight {
    color: var(--primary-gold);
  }

  .detail-list {
    display: grid;
    gap: 14px;
  }

  .detail-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 16px;
    padding-bottom: 12px;
    border-bottom: 1px dashed rgba(15, 18, 24, 0.12);
  }

  .detail-row:last-child {
    border-bottom: 0;
    padding-bottom: 0;
  }

  .detail-row .label {
    color: #777;
    font-weight: 600;
  }

  .detail-row .value {
    color: var(--dark-bg);
    font-weight: 700;
    text-align: left;
  }

  .order-item {
    display: flex;
    justify-content: space-between;
    gap: 18px;
    padding: 18px 0;
    border-bottom: 1px solid rgba(15, 18, 24, 0.08);
  }

  .order-item:first-child {
    padding-top: 0;
  }

  .order-item:last-child {
    border-bottom: 0;
    padding-bottom: 0;
  }

  .order-item-main {
    display: flex;
    gap: 14px;
    align-items: center;
    min-width: 0;
  }

  .order-thumb,
  .order-thumb-placeholder {
    width: 78px;
    height: 78px;
    border-radius: 18px;
    flex-shrink: 0;
    object-fit: cover;
    border: 1px solid rgba(15, 18, 24, 0.08);
    background: #f4f4f4;
  }

  .order-thumb-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary-gold);
    font-size: 1.6rem;
  }

  .order-item-name {
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--dark-bg);
    margin-bottom: 6px;
  }

  .order-item-sub {
    color: #757575;
    font-size: 0.92rem;
  }

  .order-item-price {
    text-align: left;
    min-width: 120px;
  }

  .order-item-price .unit {
    color: #7a7a7a;
    font-size: 0.9rem;
  }

  .order-item-price .total {
    color: var(--dark-bg);
    font-size: 1.05rem;
    font-weight: 800;
    margin-top: 6px;
  }

  .info-panel {
    height: 100%;
  }

  .action-bar {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    flex-wrap: wrap;
  }

  .btn-outline-lux {
    border: 1px solid rgba(15, 18, 24, 0.15);
    background: #fff;
    color: var(--dark-bg);
    border-radius: 12px;
    padding: 12px 20px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.25s ease;
  }

  .btn-outline-lux:hover {
    border-color: var(--primary-gold);
    color: var(--primary-gold);
  }

  .btn-danger-lux {
    border: 0;
    background: linear-gradient(135deg, #c0392b, #e74c3c);
    color: #fff;
    border-radius: 12px;
    padding: 12px 20px;
    font-weight: 800;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
  }

  .btn-danger-lux:hover {
    transform: translateY(-1px);
    box-shadow: 0 12px 24px rgba(192, 57, 43, 0.22);
  }

  @media (max-width: 991px) {
    .summary-grid { grid-template-columns: 1fr; }
    .order-item { flex-direction: column; }
    .order-item-price { min-width: 0; text-align: right; }
  }

  @media (max-width: 767px) {
    .order-hero { padding: 56px 0 28px; }
    .lux-card-header, .lux-card-body { padding: 18px; }
    .hero-meta-item { min-width: calc(50% - 7px); }
    .detail-row { flex-direction: column; align-items: stretch; gap: 6px; }
  }
</style>
@endpush

@section('content')
@php
  $statusClass = match($order->status) {
    'pending' => 'pending',
    'processing' => 'processing',
    'shipped' => 'shipped',
    'delivered' => 'delivered',
    'cancelled' => 'cancelled',
    default => 'pending',
  };

  $statusLabel = match($order->status) {
    'pending' => 'قيد الانتظار',
    'processing' => 'قيد المعالجة',
    'shipped' => 'تم الشحن',
    'delivered' => 'تم التسليم',
    'cancelled' => 'ملغي',
    default => $order->status,
  };

  $subtotal = $order->total - ($order->shipping_cost ?? 0) - ($order->tax ?? 0);
@endphp

<div class="order-hero">
  <div class="container">
    <div class="row align-items-end g-4">
      <div class="col-lg-8">
        <div class="d-flex align-items-center gap-3 flex-wrap mb-3">
          <span class="status-pill {{ $statusClass }}">{{ $statusLabel }}</span>
          <span style="color: rgba(255,255,255,0.82); font-weight: 600;">طلب رقم #{{ $order->id }}</span>
        </div>
        <h1 style="font-weight: 900; color: var(--primary-gold); margin-bottom: 10px;">تفاصيل الطلب</h1>
        <p style="margin: 0; color: rgba(255,255,255,0.78); max-width: 680px; font-size: 1.02rem;">
          مراجعة شاملة للوجبات، بيانات الشحن، حالة الدفع، وإجمالي الطلب ضمن واجهة أوضح وأكثر احترافية.
        </p>
        <div class="hero-meta">
          <div class="hero-meta-item">
            <div class="label">تاريخ الطلب</div>
            <div class="value">{{ \Carbon\Carbon::parse($order->order_date)->format('Y/m/d') }}</div>
          </div>
          <div class="hero-meta-item">
            <div class="label">الإجمالي</div>
            <div class="value">{{ number_format($order->total, 2) }} د.ل</div>
          </div>
          <div class="hero-meta-item">
            <div class="label">عدد العناصر</div>
            <div class="value">{{ $order->items->sum('quantity') }}</div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a href="{{ route('myorders.index') }}" class="btn-outline-lux">
          <i class="fas fa-arrow-right ms-2"></i> الرجوع إلى طلباتي
        </a>
      </div>
    </div>
  </div>
</div>

<div class="container order-shell">
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="lux-card mb-4">
        <div class="lux-card-header">
          <h2 style="margin: 0; font-size: 1.2rem; font-weight: 800; color: var(--dark-bg);">عناصر الطلب</h2>
          <span style="color: #7a7a7a; font-weight: 700;">{{ $order->items->count() }} عنصر</span>
        </div>
        <div class="lux-card-body">
          @foreach($order->items as $item)
            <div class="order-item">
              <div class="order-item-main">
                @if($item->meal && $item->meal->image)
                  <img src="{{ asset('storage/meals/' . $item->meal->image) }}" alt="{{ $item->meal->name }}" class="order-thumb" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                  <div class="order-thumb-placeholder" style="display: none;">
                    <i class="fas fa-utensils"></i>
                  </div>
                @else
                  <div class="order-thumb-placeholder">
                    <i class="fas fa-utensils"></i>
                  </div>
                @endif

                <div>
                  <div class="order-item-name">{{ $item->meal->name ?? 'وجبة غير متوفرة' }}</div>
                  <div class="order-item-sub">الكمية: {{ $item->quantity }}</div>
                  @if(!empty($item->notes))
                    <div class="order-item-sub mt-1">ملاحظات: {{ $item->notes }}</div>
                  @endif
                </div>
              </div>

              <div class="order-item-price">
                <div class="unit">سعر الوحدة: {{ number_format($item->unit_price, 2) }} د.ل</div>
                <div class="total">{{ number_format($item->unit_price * $item->quantity, 2) }} د.ل</div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <div class="lux-card">
        <div class="lux-card-header">
          <h2 style="margin: 0; font-size: 1.2rem; font-weight: 800; color: var(--dark-bg);">الدفع والإجماليات</h2>
        </div>
        <div class="lux-card-body">
          <div class="summary-grid">
            <div class="summary-box">
              <div class="label">المجموع الفرعي</div>
              <div class="value">{{ number_format($subtotal, 2) }} د.ل</div>
            </div>
            <div class="summary-box">
              <div class="label">رسوم الشحن</div>
              <div class="value">{{ number_format($order->shipping_cost ?? 0, 2) }} د.ل</div>
            </div>
            <div class="summary-box">
              <div class="label">الضريبة</div>
              <div class="value">{{ number_format($order->tax ?? 0, 2) }} د.ل</div>
            </div>
            <div class="summary-box">
              <div class="label">الإجمالي النهائي</div>
              <div class="value money-highlight">{{ number_format($order->total, 2) }} د.ل</div>
            </div>
          </div>

          <div class="detail-list mt-4">
            <div class="detail-row">
              <div class="label">مرجع الدفع</div>
              <div class="value">{{ $order->payment->payment_reference ?? 'غير متوفر' }}</div>
            </div>
            <div class="detail-row">
              <div class="label">حالة الدفع</div>
              <div class="value">{{ $order->payment->payment_status ?? 'غير محددة' }}</div>
            </div>
            <div class="detail-row">
              <div class="label">تاريخ الدفع</div>
              <div class="value">{{ $order->payment && $order->payment->payment_date ? \Carbon\Carbon::parse($order->payment->payment_date)->format('Y/m/d') : 'غير متوفر' }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="lux-card info-panel mb-4">
        <div class="lux-card-header">
          <h3 style="margin: 0; font-size: 1.1rem; font-weight: 800; color: var(--dark-bg);">بيانات الشحن</h3>
        </div>
        <div class="lux-card-body">
          <div class="detail-list">
            <div class="detail-row">
              <div class="label">الاسم</div>
              <div class="value">{{ $order->user->name ?? 'غير متوفر' }}</div>
            </div>
            <div class="detail-row">
              <div class="label">الهاتف</div>
              <div class="value">{{ $order->user->phone ?? ($order->shipping->phone ?? 'غير متوفر') }}</div>
            </div>
            <div class="detail-row">
              <div class="label">العنوان</div>
              <div class="value">{{ $order->shipping->address ?? 'غير متوفر' }}</div>
            </div>
            <div class="detail-row">
              <div class="label">المدينة</div>
              <div class="value">{{ $order->shipping->city ?? 'غير متوفر' }}</div>
            </div>
            <div class="detail-row">
              <div class="label">الرمز البريدي</div>
              <div class="value">{{ $order->shipping->postal ?? 'غير متوفر' }}</div>
            </div>
            <div class="detail-row">
              <div class="label">الدولة</div>
              <div class="value">{{ $order->shipping->country ?? 'غير متوفر' }}</div>
            </div>
          </div>
        </div>
      </div>

      <div class="lux-card">
        <div class="lux-card-header">
          <h3 style="margin: 0; font-size: 1.1rem; font-weight: 800; color: var(--dark-bg);">إجراءات الطلب</h3>
        </div>
        <div class="lux-card-body">
          <div class="action-bar">
            <a href="{{ route('myorders.index') }}" class="btn-outline-lux">كل الطلبات</a>
            @if($order->status === 'pending')
              <form action="{{ route('myorders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من إلغاء الطلب؟');">
                @csrf
                <button type="submit" class="btn-danger-lux">إلغاء الطلب</button>
              </form>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection