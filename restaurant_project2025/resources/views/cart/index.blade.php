@extends('layouts.app')

@push('title')
    <title>سلة الطلبات | مطعم مذاق الرافدين</title>
@endpush

@push('styles')
<style>
    .cart-header {
        background: linear-gradient(rgba(15, 18, 24, 0.8), rgba(15, 18, 24, 0.9)), url('{{ asset("images/login_background.png") }}') center/cover;
        padding: 60px 0 30px;
        color: #fff;
        text-align: center;
        border-bottom: 3px solid var(--primary-gold);
        margin-bottom: 40px;
    }
    
    .cart-box {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        padding: 2rem;
        margin-bottom: 40px;
        border: 1px solid #f0f0f0;
    }

    .table {
        vertical-align: middle;
    }
    
    .table thead th {
        border-bottom: 2px solid var(--primary-gold);
        color: var(--dark-bg);
        font-weight: 700;
        text-transform: uppercase;
        padding-bottom: 15px;
    }

    .table tbody td {
        padding: 20px 10px;
        border-bottom: 1px solid #f0f0f0;
        font-weight: 500;
    }

    .qty-btn {
        background: #f8f9fa;
        border: 1px solid #e0e0e0;
        color: var(--dark-bg);
        width: 35px;
        height: 35px;
        border-radius: 5px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
    }
    .qty-btn:hover {
        background: var(--primary-gold);
        color: #fff;
        border-color: var(--primary-gold);
    }
    
    .qty-input {
        width: 50px;
        text-align: center;
        border: 1px solid #e0e0e0;
        height: 35px;
        border-radius: 5px;
        margin: 0 5px;
        font-weight: 700;
    }

    .btn-remove {
        color: #dc3545;
        background: rgba(220,53,69,0.1);
        border: none;
        padding: 8px 15px;
        border-radius: 8px;
        transition: all 0.3s;
    }
    .btn-remove:hover {
        background: #dc3545;
        color: #fff;
    }

    .cart-summary {
        background: #fafafa;
        border-radius: 15px;
        padding: 25px;
        border: 1px solid #e0e0e0;
    }

    .total-row {
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--dark-bg);
        border-top: 2px dashed #ccc;
        padding-top: 15px;
        margin-top: 15px;
    }

    .empty-cart-state {
        padding: 60px 20px;
        text-align: center;
    }
</style>
@endpush

@section('content')
<div class="cart-header">
    <div class="container">
        <h1 style="font-weight: 800; color: var(--primary-gold);">سلة الطلبات</h1>
    </div>
</div>

<div class="container pb-5">
    <div class="cart-box">
        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger"><i class="fas fa-times-circle me-2"></i> {{ session('error') }}</div>
        @endif

        @if(isset($cartItems) && $cartItems->count() > 0)
            <div class="table-responsive">
                <table class="table text-center">
                    <thead>
                        <tr>
                            <th>الوجبة</th>
                            <th>السعر</th>
                            <th>الكمية</th>
                            <th>الإجمالي</th>
                            <th>حذف</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $totalPrice = 0; @endphp
                        @foreach($cartItems as $item)
                            @if($item->meal)
                                @php 
                                    $itemTotal = $item->meal->price * $item->quantity;
                                    $totalPrice += $itemTotal; 
                                @endphp
                                <tr data-item-id="{{ $item->id }}">
                                    <td>
                                        <div class="d-flex align-items-center justify-content-center gap-3">
                                            <img src="{{ asset('storage/meals/' . $item->meal->image) }}" alt="{{ $item->meal->name }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px;" onerror="this.style.display='none'">
                                            <span style="font-weight: 700; color: var(--dark-bg);">{{ $item->meal->name }}</span>
                                        </div>
                                    </td>
                                    <td style="color: #28a745; font-weight: 700;">{{ number_format($item->meal->price, 2) }} د.ل</td>
                                    <td>
                                        <div class="d-flex align-items-center justify-content-center">
                                            <button class="qty-btn" onclick="updateQty({{ $item->id }}, -1)">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input type="number" id="qty-{{ $item->id }}" class="qty-input mx-2" value="{{ $item->quantity }}" readonly>
                                            <button class="qty-btn" onclick="updateQty({{ $item->id }}, 1)">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td style="font-weight: 800; color: var(--dark-bg);" id="total-{{ $item->id }}">{{ number_format($itemTotal, 2) }} د.ل</td>
                                    <td>
                                        <button class="btn-remove" onclick="removeItem({{ $item->id }})">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="row justify-content-end mt-4">
                <div class="col-md-5 col-lg-4">
                    <div class="cart-summary">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">المجموع الفرعي:</span>
                            <strong id="cart-subtotal">{{ number_format($totalPrice, 2) }} د.ل</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">التوصيل:</span>
                            <strong>(حسب الموقع)</strong>
                        </div>
                        <div class="d-flex justify-content-between total-row">
                            <span>الإجمالي:</span>
                            <span style="color: var(--primary-gold);" id="cart-total">{{ number_format($totalPrice, 2) }} د.ل</span>
                        </div>
                        <a href="{{ route('checkout') }}" class="btn btn-luxury w-100 mt-4 py-3" style="font-size: 1.1rem;">
                            <i class="fas fa-credit-card me-2"></i> متابعة الدفع
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="empty-cart-state">
                <i class="fas fa-shopping-basket mb-4" style="font-size: 5rem; color: #e0e0e0;"></i>
                <h3 style="font-weight: 700; color: var(--dark-bg);">سلتك فارغة حاليا</h3>
                <p class="text-muted mb-4">اكتشف قائمة أطباقنا الشهية وأضف ما يعجبك إلى السلة!</p>
                <a href="/menu" class="btn btn-luxury px-5 py-2">تصفح المنيو</a>
            </div>
        @endif
    </div>
</div>

<form id="update-form" method="POST" style="display: none;">
    @csrf @method('PATCH')
    <input type="hidden" name="quantity" id="form-qty">
</form>
<form id="remove-form" method="POST" style="display: none;">
    @csrf @method('DELETE')
</form>
@endsection

@push('scripts')
<script>
    function updateQty(itemId, change) {
        const input = document.getElementById(`qty-${itemId}`);
        let newQty = parseInt(input.value) + change;
        if (newQty < 1) newQty = 1;
        input.value = newQty;

        const form = document.getElementById('update-form');
        form.action = `/cart/update/${itemId}`;
        document.getElementById('form-qty').value = newQty;
        form.submit();
    }

    function removeItem(itemId) {
        if (confirm('هل أنت متأكد من حذف هذه الوجبة من السلة')) {
            const form = document.getElementById('remove-form');
            form.action = `/cart/remove/${itemId}`;
            form.submit();
        }
    }
</script>
@endpush
