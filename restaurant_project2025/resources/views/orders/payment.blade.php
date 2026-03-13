{{-- تتبع دانية البوجديدي --}}
{{-- @include('layouts.partials.header') --}}

 {{-- رسالة نجاح --}}
@if(session('success'))
  <div id="modal-success" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded shadow-lg text-center">
      <h2 class="text-xl font-bold mb-4">Success!</h2>
      <p>{{ session('success') }}</p>
      <button onclick="document.getElementById('modal-success').remove()"
              class="mt-4 px-4 py-2 bg-green-500 text-white rounded">
        Close
      </button>
    </div>
  </div>
  <script>
    // توجيه بعد إغلاق النافذة
    document.getElementById('modal-success').querySelector('button').addEventListener('click', function() {
      window.location.href = "{{ route('myorders.show', session('order_id')) }}";
    });
  </script>
@endif

    {{-- رسالة خطأ --}}
    @if($errors->any())
      <div id="modal-error" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
        <div class="bg-white p-6 rounded shadow-lg text-center">
          <h2 class="text-xl font-bold text-red-600 mb-4">Process Faild Please try again later !</h2>
          <p>{{ $errors->first() }}</p>
          <button onclick="document.getElementById('modal-error').remove()"
                  class="mt-4 px-4 py-2 bg-red-500 text-white rounded">
try again          </button>
        </div>
      </div>
    @endif

    <div class="flex gap-8">

      {{-- ملخص الطلب --}}
      <div class="w-1/3 bg-white p-6 rounded shadow">
        <h3 class="text-xl font-semibold mb-4">Your order</h3>
        @foreach($cart->items as $item)
          <div class="flex justify-between items-center mb-3">
            <div>
              <p class="font-medium">{{ $item->product->product_name }}</p>
              <p class="text-sm text-gray-500">× {{ $item->quantity }}</p>
            </div>
            <div>
              {{ number_format($item->quantity * $item->product->list_price, 2) }} د.ل
            </div>
          </div>
        @endforeach

        <hr class="my-4">

        <div class="flex justify-between mb-2">
          <span>Subtotal</span><span>{{ number_format($subtotal,2) }} د.ل</span>
        </div>
        <div class="flex justify-between mb-2">
          <span>Shipping</span><span>{{ number_format($shippingCost,2) }} د.ل</span>
        </div>
        <div class="flex justify-between mb-4">
          <span>Taxes</span><span>{{ number_format($tax,2) }} د.ل</span>
        </div>

        <div class="flex justify-between text-lg font-bold mb-4">
          <span>Total</span><span>{{ number_format($total,2) }} د.ل</span>
        </div>

        <button form="checkout-form" class="w-full bg-blue-600 text-white py-2 rounded">
          Confirm order
        </button>
      </div>

      {{-- نموذج البيانات والشحن والدفع --}}
      <div class="w-2/3 bg-gray-50 p-6 rounded">
       <form id="checkout-form" method="POST" action="{{ route('checkout.process') }}">
          @csrf

          {{-- Contact information --}}
          <h4 class="font-semibold mb-2">Contact information</h4>
          <div class="grid grid-cols-2 gap-4 mb-4">
            <input type="text" name="first_name" placeholder="First name"
                   value="{{ old('first_name', auth()->user()->name) }}"
                   class="border p-2 rounded w-full">
            <input type="text" name="phone" placeholder="Phone number"
                   value="{{ old('phone', auth()->user()->phone) }}"
                   class="border p-2 rounded w-full">
          </div>

          {{-- Shipping information --}}
          <h4 class="font-semibold mb-2">Shipping information</h4>
          <div class="space-y-3 mb-4">
            <input type="text" name="country" placeholder="Country" class="border p-2 rounded" required>
<input type="text" name="city" placeholder="City" class="border p-2 rounded" required>
<input type="text" name="address" placeholder="Address" class="border p-2 rounded" required>
<input type="text" name="postal" placeholder="Postal code" class="border p-2 rounded" required>
          </div>

          {{-- Payment method --}}
          <h4 class="font-semibold mb-2">Payment</h4>
          <div class="flex items-center space-x-6 mb-4">
            <label><input type="radio" name="payment_method" value="stripe" checked> Stripe</label>
            <label><input type="radio" name="payment_method" value="paypal"> PayPal</label>
          </div>

          {{-- Stripe Elements --}}
          <div id="stripe-section">
            <label class="block mb-1">Card details</label>
            <div id="card-element" class="border p-2 rounded mb-2"></div>
            <div id="card-errors" class="text-red-600 text-sm mb-4"></div>
          </div>

          <div id="paypal-section" class="hidden">
    <div id="paypal-button-container" class="mt-4"></div>
    <p class="text-sm text-gray-500 mt-2">سيتم توجيهك إلى موقع PayPal لإتمام الدفع</p>
</div>
          {{-- Hidden fields for Stripe --}}
          <input type="hidden" name="stripe_payment_intent" id="stripe_payment_intent">
          <input type="hidden" name="stripe_payment_status" id="stripe_payment_status">

        </form>
      </div>
    </div>


@push('scripts')
  <script src="https://js.stripe.com/v3/"></script>
  <script src="https://www.paypal.com/sdk/js?client-id={{ config('services.paypal.live.client_id') }}&currency=USD"></script>
  <script>
    const stripe = Stripe('{{ config('services.stripe.key') }}');
    const elements = stripe.elements();
    const cardEl = elements.create('card');
    cardEl.mount('#card-element');

    // Toggle payment sections
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
      radio.addEventListener('change', e => {
        if (e.target.value === 'stripe') {
          document.getElementById('stripe-section').classList.remove('hidden');
          document.getElementById('paypal-section').classList.add('hidden');
        } else {
          document.getElementById('stripe-section').classList.add('hidden');
          document.getElementById('paypal-section').classList.remove('hidden');
        }
      });
    });

    // Handle form submission
    document.getElementById('checkout-form').addEventListener('submit', async e => {
      const method = document.querySelector('input[name="payment_method"]:checked').value;
      if (method === 'stripe') {
        e.preventDefault();

        // Create PaymentIntent
        const res = await fetch("{{ route('checkout.stripe.intent') }}", {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          body: JSON.stringify({})
        });
        const { clientSecret } = await res.json();

        // Confirm card payment
        const { error, paymentIntent } = await stripe.confirmCardPayment(clientSecret, {
          payment_method: { card: cardEl }
        });

        if (error) {
          document.getElementById('card-errors').textContent = error.message;
        } else {
          // Fill hidden inputs and submit
          document.getElementById('stripe_payment_intent').value = paymentIntent.id;
          document.getElementById('stripe_payment_status').value = paymentIntent.status;
          e.target.submit();
        }
      }
      // PayPal goes through normal POST to checkout.process
    });
  </script>



@include('layouts.partials.footer')