@extends('layouts.app')

@push('styles')
<style>
  .payment-option {
    transition: all 0.3s ease;
    border: 2px solid #e5e7eb;
  }
  
  .payment-option:hover {
    background-color: #fef7f0;
    border-color: #fb923c;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(251, 146, 60, 0.15);
  }
  
  .payment-option:has(input:checked),
  .payment-option.border-orange-500 {
    background-color: #fff7ed;
    border-color: #ea580c !important;
    box-shadow: 0 0 0 1px #ea580c, 0 4px 12px rgba(234, 88, 12, 0.15);
  }
  
  .payment-option input[type="radio"]:checked {
    background-color: #ea580c;
    border-color: #ea580c;
  }
  
  /* Custom radio button styling */
  .payment-option input[type="radio"] {
    appearance: none;
    background-color: white;
    border: 2px solid #d1d5db;
    border-radius: 50%;
    width: 1rem;
    height: 1rem;
    position: relative;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  
  .payment-option input[type="radio"]:checked::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background-color: white;
  }
  
  /* Payment sections smooth transitions */
  #stripe-section, #paypal-section {
    transition: opacity 0.3s ease, max-height 0.3s ease;
  }
  
  /* Form styling enhancements */
  .form-input {
    transition: all 0.2s ease;
  }
  
  .form-input:focus {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.15);
  }
  
  /* Button hover effects */
  button[form="checkout-form"] {
    transition: all 0.3s ease;
  }
  
  button[form="checkout-form"]:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.3);
  }
  
  button[form="checkout-form"]:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
  }
  
  /* Enhanced Stripe element styling */
  .stripe-element {
    border: 1px solid #d1d5db;
    border-radius: 8px;
    padding: 12px;
    background-color: white;
    min-height: 44px;
    transition: all 0.2s ease;
    position: relative;
  }
  
  .stripe-element:focus-within {
    border-color: #ea580c !important;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.1);
  }
  
  .stripe-element.complete {
    border-color: #059669 !important;
    background-color: #f0fdf4;
  }
  
  .stripe-element.invalid {
    border-color: #dc2626 !important;
    background-color: #fef2f2;
  }
  
  /* Critical: Ensure Stripe iframes are properly styled and visible */
  .stripe-element .StripeElement {
    width: 100%;
    background-color: transparent;
  }
  
  .stripe-element .StripeElement--focus {
    box-shadow: none;
  }
  
  /* Override any iframe restrictions */
  .stripe-element iframe {
    width: 100% !important;
    height: 20px !important;
    border: none !important;
    background: transparent !important;
    display: block !important;
    visibility: visible !important;
  }
</style>
@endpush

@section('content')
<div class="container mx-auto px-4 py-8 pt-20">
    <h1 class="text-3xl font-bold mb-8 text-center" style="color: #0c1a2c;">🛒 إتمام الطلب</h1>

    {{-- رسالة نجاح --}}
    @if(session('success'))
      <div id="modal-success" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded shadow-lg text-center">
          <h2 class="text-xl font-bold mb-4">تم بنجاح!</h2>
          <p>{{ session('success') }}</p>
          <button onclick="document.getElementById('modal-success').remove()"
                  class="mt-4 px-4 py-2 bg-green-500 text-white rounded">
            إغلاق
          </button>
        </div>
      </div>
      <script>
        document.getElementById('modal-success').querySelector('button').addEventListener('click', function() {
          window.location.href = "{{ route('myorders.show', session('order_id')) }}";
        });
      </script>
    @endif

    {{-- رسالة خطأ --}}
    @if($errors->any())
      <div id="modal-error" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded shadow-lg text-center">
          <h2 class="text-xl font-bold text-red-600 mb-4">فشل في العملية! يرجى المحاولة مرة أخرى</h2>
          <p>{{ $errors->first() }}</p>
          <button onclick="document.getElementById('modal-error').remove()"
                  class="mt-4 px-4 py-2 bg-red-500 text-white rounded">
            المحاولة مرة أخرى
          </button>
        </div>
      </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

      {{-- ملخص الطلب --}}
      <div class="lg:col-span-1">
        <div class="bg-white p-6 rounded-lg shadow-lg sticky top-4">
          <h3 class="text-xl font-bold mb-4" style="color: #0c1a2c;">ملخص طلبك</h3>
          
          @foreach($cart->items as $item)
            <div class="flex justify-between items-center mb-3 pb-3 border-b border-gray-100">
              <div>
                <p class="font-medium text-gray-800">{{ $item->meal->name ?? 'وجبة غير متوفرة' }}</p>
                <p class="text-sm text-gray-500">الكمية: {{ $item->quantity }}</p>
              </div>
              <div class="text-green-600 font-bold">
                {{ number_format($item->quantity * ($item->meal->price ?? 0), 2) }} د.ل
              </div>
            </div>
          @endforeach

          <div class="mt-6 space-y-3">
            <div class="flex justify-between">
              <span>المجموع الفرعي:</span>
              <span>{{ number_format($subtotal,2) }} د.ل</span>
            </div>
            <div class="flex justify-between">
              <span>الشحن:</span>
              <span class="text-green-600">{{ number_format($shippingCost,2) }} د.ل</span>
            </div>
            <div class="flex justify-between">
              <span>الضرائب:</span>
              <span>{{ number_format($tax,2) }} د.ل</span>
            </div>
            <hr class="my-3">
            <div class="flex justify-between text-lg font-bold">
              <span>المجموع الكلي:</span>
              <span class="text-green-600">{{ number_format($total,2) }} د.ل</span>
            </div>
          </div>

          <button form="checkout-form" class="w-full bg-orange-500 hover:bg-orange-600 text-white py-3 rounded-lg font-medium mt-6 transition-colors">
            🎯 تأكيد الطلب
          </button>
        </div>
      </div>

      {{-- نموذج البيانات والشحن والدفع --}}
      <div class="lg:col-span-2">
        <div class="bg-white p-6 rounded-lg shadow-lg">
          <form id="checkout-form" method="POST" action="{{ route('checkout.process') }}">
            @csrf

            {{-- معلومات الاتصال --}}
            <h4 class="text-lg font-bold mb-4" style="color: #0c1a2c;">معلومات الاتصال</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
              <input type="text" name="first_name" placeholder="الاسم الأول"
                     value="{{ old('first_name', auth()->user()->name) }}"
                     class="border border-gray-300 p-3 rounded-lg w-full focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
              <input type="text" name="phone" placeholder="رقم الهاتف"
                     value="{{ old('phone', auth()->user()->phone) }}"
                     class="border border-gray-300 p-3 rounded-lg w-full focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
            </div>

            {{-- معلومات الشحن --}}
            <h4 class="text-lg font-bold mb-4" style="color: #0c1a2c;">معلومات الشحن</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
              <input type="text" name="country" placeholder="الدولة" 
                     class="border border-gray-300 p-3 rounded-lg w-full focus:ring-2 focus:ring-orange-500 focus:border-orange-500" required>
              <input type="text" name="city" placeholder="المدينة" 
                     class="border border-gray-300 p-3 rounded-lg w-full focus:ring-2 focus:ring-orange-500 focus:border-orange-500" required>
              <input type="text" name="address" placeholder="العنوان" 
                     class="md:col-span-2 border border-gray-300 p-3 rounded-lg w-full focus:ring-2 focus:ring-orange-500 focus:border-orange-500" required>
              <input type="text" name="postal" placeholder="الرمز البريدي" 
                     class="border border-gray-300 p-3 rounded-lg w-full focus:ring-2 focus:ring-orange-500 focus:border-orange-500" required>
            </div>

            {{-- طريقة الدفع --}}
            <h4 class="text-lg font-bold mb-4" style="color: #0c1a2c;">طريقة الدفع</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
              <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-orange-300 transition-colors payment-option">
                <input type="radio" name="payment_method" value="stripe" checked class="w-4 h-4 text-orange-500 border-gray-300 focus:ring-orange-500 ml-3"> 
                <div class="flex items-center">
                  <span class="text-2xl ml-2">💳</span>
                  <div>
                    <span class="font-medium">بطاقة ائتمان</span>
                    <p class="text-sm text-gray-500">Stripe - آمن وسريع</p>
                  </div>
                </div>
              </label>
              <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-orange-300 transition-colors payment-option">
                <input type="radio" name="payment_method" value="paypal" class="w-4 h-4 text-orange-500 border-gray-300 focus:ring-orange-500 ml-3"> 
                <div class="flex items-center">
                  <span class="text-2xl ml-2">🅿️</span>
                  <div>
                    <span class="font-medium">PayPal</span>
                    <p class="text-sm text-gray-500">دفع عبر PayPal</p>
                  </div>
                </div>
              </label>
            </div>

            {{-- Stripe Elements --}}
            <div id="stripe-section">
              <label class="block mb-4 font-medium text-gray-700">بيانات البطاقة</label>
              
              {{-- Fallback HTML inputs for testing --}}
              <div id="fallback-inputs" class="hidden">
                <div class="mb-4">
                  <label class="block text-sm font-medium text-gray-700 mb-2">رقم البطاقة</label>
                  <input type="text" id="fallback-card-number" placeholder="1234 5678 9012 3456" 
                         class="w-full border border-gray-300 p-4 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                         maxlength="19">
                  <div class="text-sm text-gray-500 mt-1">For testing: 4242 4242 4242 4242</div>
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">تاريخ الانتهاء</label>
                    <input type="text" id="fallback-expiry" placeholder="MM/YY" 
                           class="w-full border border-gray-300 p-4 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                           maxlength="5">
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">رمز الأمان (CVC)</label>
                    <input type="text" id="fallback-cvc" placeholder="123" 
                           class="w-full border border-gray-300 p-4 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                           maxlength="4">
                  </div>
                </div>
              </div>
              
              {{-- Stripe Elements --}}
              <div id="stripe-elements">
                {{-- Card Number --}}
                <div class="mb-4">
                  <label class="block text-sm font-medium text-gray-700 mb-2">رقم البطاقة</label>
                  <div id="card-number-element" class="stripe-element"></div>
                  <div id="card-number-errors" class="text-red-600 text-sm mt-1 min-h-[20px]"></div>
                </div>
                
                {{-- Expiry and CVC --}}
                <div class="grid grid-cols-2 gap-4 mb-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">تاريخ الانتهاء</label>
                    <div id="card-expiry-element" class="stripe-element"></div>
                    <div id="card-expiry-errors" class="text-red-600 text-sm mt-1 min-h-[20px]"></div>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">رمز الأمان (CVC)</label>
                    <div id="card-cvc-element" class="stripe-element"></div>
                    <div id="card-cvc-errors" class="text-red-600 text-sm mt-1 min-h-[20px]"></div>
                  </div>
                </div>
              </div>
              
              {{-- Switch button for testing --}}
              <div class="mb-4 p-3 bg-blue-50 rounded-lg">
                <button type="button" id="test-stripe-interaction" class="mr-4 text-sm bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                  Test Stripe Fields
                </button>
                <button type="button" id="switch-input-mode" class="text-sm text-blue-600 hover:text-blue-800 underline">
                  Switch to fallback inputs
                </button>
                <div id="stripe-test-result" class="mt-2 text-sm"></div>
              </div>
              
              {{-- General card errors --}}
              <div id="card-errors" class="text-red-600 text-sm mb-4 min-h-[20px]"></div>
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
    </div>
  </div>
@endsection

@push('scripts')
  <script src="https://js.stripe.com/v3/"></script>
  <script src="https://www.paypal.com/sdk/js?client-id={{ config('services.paypal.live.client_id') }}&currency=USD"></script>
  <script>
    // Initialize Stripe with separate card elements
    let stripe, elements, cardNumberElement, cardExpiryElement, cardCvcElement;
    
    document.addEventListener('DOMContentLoaded', function() {
      console.log('DOM loaded, initializing Stripe...');
      
      try {
        const stripeKey = '{{ config('services.stripe.key') }}';
        console.log('Stripe key available:', !!stripeKey);
        
        if (!stripeKey) {
          console.error('Stripe key not found');
          document.getElementById('card-errors').textContent = 'خطأ في إعداد Stripe. يرجى المحاولة لاحقاً.';
          return;
        }
        
        stripe = Stripe(stripeKey);
        elements = stripe.elements();
        
        // Enhanced styling for all card elements
        const elementStyles = {
          style: {
            base: {
              fontSize: '16px',
              color: '#1f2937',
              fontFamily: 'system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif',
              fontWeight: '400',
              lineHeight: '1.5',
              '::placeholder': {
                color: '#9ca3af',
              },
            },
            invalid: {
              color: '#dc2626',
              iconColor: '#dc2626',
            },
            complete: {
              color: '#059669',
              iconColor: '#059669',
            },
          },
          classes: {
            focus: 'focused',
            empty: 'empty',
            invalid: 'invalid',
            complete: 'complete',
          },
        };
        
        // Create separate card elements
        cardNumberElement = elements.create('cardNumber', elementStyles);
        cardExpiryElement = elements.create('cardExpiry', elementStyles);
        cardCvcElement = elements.create('cardCvc', elementStyles);
        
        // Wait for DOM to be fully ready before mounting
        setTimeout(() => {
          // Mount each element to its container
          const cardNumberContainer = document.getElementById('card-number-element');
          const cardExpiryContainer = document.getElementById('card-expiry-element');
          const cardCvcContainer = document.getElementById('card-cvc-element');
          
          if (cardNumberContainer && cardExpiryContainer && cardCvcContainer) {
            try {
              cardNumberElement.mount('#card-number-element');
              cardExpiryElement.mount('#card-expiry-element');
              cardCvcElement.mount('#card-cvc-element');
              console.log('All card elements mounted successfully');
              
              // Add visual feedback that elements are ready
              document.getElementById('card-errors').innerHTML = '<span class="text-green-600">✓ Payment fields are ready - you can now enter your card details</span>';
              setTimeout(() => {
                document.getElementById('card-errors').innerHTML = '';
              }, 3000);
              
            } catch (error) {
              console.error('Error mounting card elements:', error);
              document.getElementById('card-errors').innerHTML = '<span class="text-red-600">Error loading payment fields. Please refresh the page.</span>';
            }
          } else {
            console.error('One or more card element containers not found');
            document.getElementById('card-errors').innerHTML = '<span class="text-red-600">Payment field containers not found. Please refresh the page.</span>';
            return;
          }
        }, 100);
        
        // Handle real-time validation errors for each element
        cardNumberElement.on('change', ({error, complete}) => {
          const displayError = document.getElementById('card-number-errors');
          const container = document.getElementById('card-number-element');
          
          if (error) {
            displayError.textContent = error.message;
            displayError.className = 'text-red-600 text-sm mt-1 min-h-[20px]';
            container.classList.add('invalid');
            container.classList.remove('complete');
          } else {
            displayError.textContent = '';
            displayError.className = 'text-green-600 text-sm mt-1 min-h-[20px]';
            container.classList.remove('invalid');
            if (complete) {
              container.classList.add('complete');
            } else {
              container.classList.remove('complete');
            }
          }
        });
        
        cardExpiryElement.on('change', ({error, complete}) => {
          const displayError = document.getElementById('card-expiry-errors');
          const container = document.getElementById('card-expiry-element');
          
          if (error) {
            displayError.textContent = error.message;
            displayError.className = 'text-red-600 text-sm mt-1 min-h-[20px]';
            container.classList.add('invalid');
            container.classList.remove('complete');
          } else {
            displayError.textContent = '';
            displayError.className = 'text-green-600 text-sm mt-1 min-h-[20px]';
            container.classList.remove('invalid');
            if (complete) {
              container.classList.add('complete');
            } else {
              container.classList.remove('complete');
            }
          }
        });
        
        cardCvcElement.on('change', ({error, complete}) => {
          const displayError = document.getElementById('card-cvc-errors');
          const container = document.getElementById('card-cvc-element');
          
          if (error) {
            displayError.textContent = error.message;
            displayError.className = 'text-red-600 text-sm mt-1 min-h-[20px]';
            container.classList.add('invalid');
            container.classList.remove('complete');
          } else {
            displayError.textContent = '';
            displayError.className = 'text-green-600 text-sm mt-1 min-h-[20px]';
            container.classList.remove('invalid');
            if (complete) {
              container.classList.add('complete');
            } else {
              container.classList.remove('complete');
            }
          }
        });
        
        // Add ready event listeners with debugging
        cardNumberElement.on('ready', () => {
          console.log('Card number element is ready and interactive');
          const container = document.getElementById('card-number-element');
          container.style.backgroundColor = '#f9fafb';
          setTimeout(() => {
            container.style.backgroundColor = 'white';
          }, 1000);
        });
        
        cardExpiryElement.on('ready', () => {
          console.log('Card expiry element is ready and interactive');
        });
        
        cardCvcElement.on('ready', () => {
          console.log('Card CVC element is ready and interactive');
        });
        
        // Add focus/blur event listeners for better UX
        cardNumberElement.on('focus', () => {
          console.log('Card number focused - user interaction detected');
          document.getElementById('card-number-element').style.borderColor = '#ea580c';
        });
        
        cardNumberElement.on('blur', () => {
          document.getElementById('card-number-element').style.borderColor = '#d1d5db';
        });
        
        cardExpiryElement.on('focus', () => {
          console.log('Card expiry focused - user interaction detected');
          document.getElementById('card-expiry-element').style.borderColor = '#ea580c';
        });
        
        cardExpiryElement.on('blur', () => {
          document.getElementById('card-expiry-element').style.borderColor = '#d1d5db';
        });
        
        cardCvcElement.on('focus', () => {
          console.log('Card CVC focused - user interaction detected');
          document.getElementById('card-cvc-element').style.borderColor = '#ea580c';
        });
        
        cardCvcElement.on('blur', () => {
          document.getElementById('card-cvc-element').style.borderColor = '#d1d5db';
        });
        
        console.log('Stripe initialized successfully with separate card elements');
        
        // Add test functionality
        document.getElementById('test-stripe-interaction').addEventListener('click', function() {
          const testResult = document.getElementById('stripe-test-result');
          testResult.innerHTML = '<span class="text-blue-600">Testing Stripe field interaction...</span>';
          
          // Test if elements are mounted and interactive
          if (cardNumberElement && cardExpiryElement && cardCvcElement) {
            testResult.innerHTML = '<span class="text-green-600">✓ All Stripe elements are properly initialized. Try typing in the card number field above.</span>';
            
            // Focus on card number field to test interaction
            setTimeout(() => {
              cardNumberElement.focus();
            }, 500);
          } else {
            testResult.innerHTML = '<span class="text-red-600">✗ Stripe elements not properly initialized.</span>';
          }
        });
        
        // Switch to fallback inputs for testing
        document.getElementById('switch-input-mode').addEventListener('click', function() {
          const stripeSection = document.getElementById('stripe-section');
          const currentHTML = stripeSection.innerHTML;
          
          stripeSection.innerHTML = `
            <div class="space-y-4">
              <h3 class="text-lg font-semibold mb-4">Fallback Card Input (For Testing)</h3>
              <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Card Number</label>
                <input type="text" name="fallback_card_number" placeholder="4242 4242 4242 4242" 
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500">
              </div>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Expiry Date</label>
                  <input type="text" name="fallback_expiry" placeholder="MM/YY" 
                         class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">CVC</label>
                  <input type="text" name="fallback_cvc" placeholder="123" 
                         class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500">
                </div>
              </div>
              <button type="button" onclick="location.reload()" class="text-sm text-blue-600 hover:text-blue-800 underline">
                ← Back to Stripe Elements
              </button>
              <div class="p-3 bg-yellow-50 rounded-lg text-sm text-yellow-800">
                <strong>Note:</strong> This is a fallback test input. The actual payment will still use Stripe.
              </div>
            </div>
          `;
        });
        
      } catch (error) {
        console.error('Error initializing Stripe:', error);
        document.getElementById('card-errors').textContent = 'خطأ في تحميل Stripe. يرجى تحديث الصفحة.';
      }

      // Enhanced payment method toggle with visual feedback
      document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', e => {
          // Update visual state of payment options
          document.querySelectorAll('.payment-option').forEach(option => {
            option.classList.remove('border-orange-500', 'bg-orange-50');
            option.classList.add('border-gray-200');
          });
          
          // Highlight selected option
          const selectedOption = e.target.closest('.payment-option');
          selectedOption.classList.remove('border-gray-200');
          selectedOption.classList.add('border-orange-500', 'bg-orange-50');
          
          // Toggle payment sections
          if (e.target.value === 'stripe') {
            document.getElementById('stripe-section').classList.remove('hidden');
            document.getElementById('paypal-section').classList.add('hidden');
            
            // Add smooth transition
            setTimeout(() => {
              document.getElementById('stripe-section').style.opacity = '1';
            }, 100);
          } else {
            document.getElementById('stripe-section').classList.add('hidden');
            document.getElementById('paypal-section').classList.remove('hidden');
            
            // Add smooth transition
            setTimeout(() => {
              document.getElementById('paypal-section').style.opacity = '1';
            }, 100);
          }
        });
      });

      // Initialize default state
      const defaultSelected = document.querySelector('input[name="payment_method"]:checked');
      if (defaultSelected) {
        defaultSelected.closest('.payment-option').classList.add('border-orange-500', 'bg-orange-50');
      }
    });

    // Enhanced form submission with loading states
    document.getElementById('checkout-form').addEventListener('submit', async e => {
      const method = document.querySelector('input[name="payment_method"]:checked').value;
      const submitBtn = document.querySelector('button[form="checkout-form"]');
      
      if (method === 'stripe') {
        e.preventDefault();
        
        // Validate that card elements are complete
        if (!cardNumberElement || !cardExpiryElement || !cardCvcElement) {
          document.getElementById('card-errors').textContent = 'حقول البطاقة غير مكتملة. يرجى تحديث الصفحة والمحاولة مرة أخرى.';
          return;
        }
        
        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '⏳ جاري المعالجة...';

        try {
          // Create PaymentIntent
          console.log('Creating payment intent...');
          const res = await fetch("{{ route('checkout.stripe.intent') }}", {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({})
          });
          
          const data = await res.json();
          console.log('Payment intent response:', data);
          
          if (!res.ok) {
            console.error('Payment intent creation failed:', data);
            throw new Error(data.message || 'فشل في إنشاء معاملة الدفع');
          }

          // Confirm card payment using separate elements
          console.log('Confirming card payment...');
          const { error, paymentIntent } = await stripe.confirmCardPayment(data.clientSecret, {
            payment_method: {
              card: cardNumberElement,
              billing_details: {
                name: document.querySelector('input[name="first_name"]').value || 'Guest',
              },
            }
          });

          if (error) {
            console.error('Payment confirmation error:', error);
            document.getElementById('card-errors').textContent = error.message;
            // Reset button
            submitBtn.disabled = false;
            submitBtn.innerHTML = '🎯 تأكيد الطلب';
          } else {
            console.log('Payment confirmed successfully:', paymentIntent);
            // Fill hidden inputs and submit
            document.getElementById('stripe_payment_intent').value = paymentIntent.id;
            document.getElementById('stripe_payment_status').value = paymentIntent.status;
            submitBtn.innerHTML = '✅ تم الدفع! جاري التحويل...';
            
            // Debug the form data before submission
            const formData = new FormData(e.target);
            console.log('Form data before submission:');
            for (let [key, value] of formData.entries()) {
              console.log(key, value);
            }
            
            e.target.submit();
          }
        } catch (error) {
          console.error('Checkout process error:', error);
          document.getElementById('card-errors').textContent = error.message || 'حدث خطأ أثناء معالجة الدفع';
          // Reset button
          submitBtn.disabled = false;
          submitBtn.innerHTML = '🎯 تأكيد الطلب';
        }
      } else {
        // PayPal - show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '⏳ جاري التوجيه إلى PayPal...';
      }
    });
  </script>
@endpush
