<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stripe Debug Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .stripe-element {
            background-color: white !important;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 16px;
            min-height: 50px;
            display: flex;
            align-items: center;
        }
        
        .stripe-element:focus-within {
            border-color: #3b82f6;
            outline: 2px solid #93c5fd;
            outline-offset: 2px;
        }
        
        .stripe-element iframe {
            width: 100% !important;
            height: 100% !important;
            border: none !important;
        }
    </style>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow-lg">
        <h1 class="text-2xl font-bold mb-6">Stripe Elements Debug Test</h1>
        
        <div id="status" class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded">
            Initializing...
        </div>
        
        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Card Number</label>
            <div id="card-number-element" class="stripe-element"></div>
            <div id="card-number-errors" class="text-red-600 text-sm mt-1"></div>
        </div>
        
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-2">Expiry</label>
                <div id="card-expiry-element" class="stripe-element"></div>
                <div id="card-expiry-errors" class="text-red-600 text-sm mt-1"></div>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">CVC</label>
                <div id="card-cvc-element" class="stripe-element"></div>
                <div id="card-cvc-errors" class="text-red-600 text-sm mt-1"></div>
            </div>
        </div>
        
        <button id="test-btn" class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600">
            Test Card Elements
        </button>
        
        <div id="logs" class="mt-4 bg-gray-50 p-3 rounded text-sm max-h-40 overflow-y-auto"></div>
    </div>

    <script src="https://js.stripe.com/v3/"></script>
    <script>
        const stripeKey = '{{ config('services.stripe.key') }}';
        const statusEl = document.getElementById('status');
        const logsEl = document.getElementById('logs');
        
        function log(message) {
            console.log(message);
            logsEl.innerHTML += '<div>' + new Date().toLocaleTimeString() + ': ' + message + '</div>';
            logsEl.scrollTop = logsEl.scrollHeight;
        }
        
        log('Starting Stripe test with key: ' + (stripeKey ? 'FOUND' : 'MISSING'));
        
        if (!stripeKey) {
            statusEl.innerHTML = '❌ Stripe key missing';
            statusEl.className = 'mb-4 p-3 bg-red-50 border border-red-200 rounded';
        } else {
            try {
                const stripe = Stripe(stripeKey);
                const elements = stripe.elements();
                
                const elementStyles = {
                    style: {
                        base: {
                            fontSize: '16px',
                            color: '#1f2937',
                            fontFamily: '"Inter", system-ui, sans-serif',
                            '::placeholder': {
                                color: '#9ca3af',
                            },
                        },
                        invalid: {
                            color: '#dc2626',
                        },
                    },
                };
                
                const cardNumber = elements.create('cardNumber', elementStyles);
                const cardExpiry = elements.create('cardExpiry', elementStyles);
                const cardCvc = elements.create('cardCvc', elementStyles);
                
                log('Elements created, mounting...');
                
                cardNumber.mount('#card-number-element');
                cardExpiry.mount('#card-expiry-element');
                cardCvc.mount('#card-cvc-element');
                
                log('Elements mounted');
                
                cardNumber.on('ready', () => {
                    log('Card number ready - you can type now!');
                    statusEl.innerHTML = '✅ All elements ready - Try typing!';
                    statusEl.className = 'mb-4 p-3 bg-green-50 border border-green-200 rounded';
                });
                
                cardNumber.on('change', (event) => {
                    log('Card number changed: ' + (event.complete ? 'COMPLETE' : 'INCOMPLETE'));
                    if (event.error) {
                        log('Card number error: ' + event.error.message);
                    }
                });
                
                cardExpiry.on('change', (event) => {
                    log('Expiry changed: ' + (event.complete ? 'COMPLETE' : 'INCOMPLETE'));
                });
                
                cardCvc.on('change', (event) => {
                    log('CVC changed: ' + (event.complete ? 'COMPLETE' : 'INCOMPLETE'));
                });
                
                cardNumber.on('focus', () => log('Card number focused'));
                cardExpiry.on('focus', () => log('Expiry focused'));
                cardCvc.on('focus', () => log('CVC focused'));
                
                log('All event listeners attached');
                
            } catch (error) {
                log('ERROR: ' + error.message);
                statusEl.innerHTML = '❌ Error: ' + error.message;
                statusEl.className = 'mb-4 p-3 bg-red-50 border border-red-200 rounded';
            }
        }
        
        document.getElementById('test-btn').addEventListener('click', () => {
            log('Test button clicked');
        });
    </script>
</body>
</html>
