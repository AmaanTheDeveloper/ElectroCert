<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Checkout - ElectroCert</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .card-input {
            transition: all 0.2s ease;
        }
        .card-input:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">ElectroCert</h1>
                <p class="text-sm text-emerald-600 font-medium">Secure Checkout</p>
            </div>
            <div class="bg-emerald-600 text-white text-xs px-3 py-1 rounded-full flex items-center gap-1 font-medium">
                <i class="fas fa-lock"></i>
                SECURE
            </div>
        </div>

        <!-- Plan Info -->
        <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 mb-8">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Selected Plan</p>
                    <p class="text-xl font-semibold text-gray-900">{{ $plan->name }}</p>
                </div>
                <div class="text-right">
                    <p class="text-3xl font-bold text-blue-600">PKR {{ number_format($plan->price, 2) }}</p>
                </div>
            </div>
        </div>

        <form action="{{ route('subscribe.process') }}" method="POST" id="payment-form">
            @csrf
            <input type="hidden" name="plan_id" value="{{ $plan->id }}">

            <div class="space-y-6">
                <!-- Cardholder Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cardholder Name</label>
                    <div class="relative">
                        <i class="fas fa-user absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input 
                            type="text" 
                            name="cardholder_name"
                            class="card-input w-full pl-10 p-3 border border-gray-300 rounded-xl focus:outline-none" 
                            placeholder="John Doe" 
                            required>
                    </div>
                </div>

                <!-- Card Number -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Card Number</label>
                    <div class="relative">
                        <i class="fas fa-credit-card absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input 
                            type="text" 
                            name="card_number"
                            id="card-number"
                            maxlength="19"
                            class="card-input w-full pl-10 p-3 border border-gray-300 rounded-xl focus:outline-none font-mono" 
                            placeholder="4242 4242 4242 4242" 
                            required>
                    </div>
                </div>

                <!-- Expiry Date -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Expiry Date</label>
                    <input 
                        type="text" 
                        name="expiry_date"
                        id="expiry-date"
                        maxlength="5"
                        class="card-input w-full p-3 border border-gray-300 rounded-xl focus:outline-none font-mono text-center" 
                        placeholder="MM/YY" 
                        required>
                </div>
            </div>

            <!-- Submit Button -->
            <button 
                type="submit" 
                class="mt-8 w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white py-4 rounded-2xl font-semibold text-lg shadow-lg transition-all flex items-center justify-center gap-2">
                <i class="fas fa-lock"></i>
                Pay PKR {{ number_format($plan->price, 2) }} Securely
            </button>

            <p class="text-center text-xs text-gray-500 mt-6">
                🔒 Your payment is protected with 256-bit SSL encryption
            </p>
        </form>
    </div>

    <script>
        // Card number formatting
        document.getElementById('card-number').addEventListener('input', function(e) {
            let val = e.target.value.replace(/\D/g, '');
            e.target.value = val.replace(/(.{4})/g, '$1 ').trim().slice(0, 19);
        });

        // Expiry date formatting
        document.getElementById('expiry-date').addEventListener('input', function(e) {
            let val = e.target.value.replace(/\D/g, '');
            if (val.length > 2) val = val.slice(0,2) + '/' + val.slice(2,4);
            e.target.value = val;
        });
    </script>
</body>
</html>