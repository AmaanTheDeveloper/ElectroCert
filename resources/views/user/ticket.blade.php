<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Payment Successful - ElectrCert</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <style>
        .glass-certificate {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-6">

    <div class="max-w-md w-full glass-certificate p-8 rounded-3xl shadow-2xl border text-center space-y-6">
        <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center mx-auto text-emerald-600 animate-bounce">
            <span class="material-symbols-outlined text-4xl">check_circle</span>
        </div>
        
        <h1 class="text-3xl font-extrabold text-gray-900">Payment Successful!</h1>
        <p class="text-gray-500">Aapka plan kamyabi se activate ho gaya hai.</p>

        <div class="bg-white p-6 rounded-2xl border border-dashed border-gray-300 text-left space-y-3">
            <div class="flex justify-between text-sm">
                <span class="text-gray-400">Transaction ID:</span>
                <span class="font-mono font-bold text-gray-800">{{ $payment->transaction_id }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-400">Ticket Code:</span>
                <span class="font-mono font-bold text-blue-600">{{ $ticket->ticket_code }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-400">Amount Paid:</span>
                <span class="font-bold text-gray-800">PKR {{ $payment->amount }}</span>
            </div>
        </div>

        <p class="text-xs text-amber-600 font-semibold bg-amber-50 py-2 rounded-lg">
            🔄 Please wait... 
You are being sent to the dashboard in 5 seconds.
        </p>

        <a href="{{ route('user.dashboard') }}" class="block w-full py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700">
            Go to Dashboard Now
        </a>
    </div>

    <script>
        setTimeout(() => {
            window.location.href = "{{ route('user.dashboard') }}";
        }, 5000); // 5000 milliseconds = 5 seconds
    </script>
</body>
</html>