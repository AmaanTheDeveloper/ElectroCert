<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Page Not Found | ElectroCert</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&amp;display=swap" rel="stylesheet"/>
    
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#003441",
                        "secondary": "#735c00",
                        "on-secondary": "#ffffff",
                        "background": "#fcf9f4",
                        "on-surface-variant": "#40484b",
                        "outline-variant": "#c0c8cb"
                    },
                    fontFamily: {
                        "sans": ["Geist"]
                    }
                }
            }
        }
    </script>
    <style>
        body { background-color: #fcf9f4; color: #1c1c19; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    </style>
</head>
<body class="font-sans min-h-screen flex items-center justify-center p-6 selection:bg-secondary/30">

    <div class="max-w-xl w-full text-center space-y-8">
        <div class="relative inline-flex items-center justify-center w-28 h-28 bg-primary/5 rounded-3xl border border-outline-variant/30 shadow-sm animate-bounce duration-[3000ms]">
            <span class="material-symbols-outlined text-primary text-[56px]">running_with_errors</span>
            <div class="absolute -top-1 -right-1 w-4 h-4 bg-secondary rounded-full ping animate-pulse"></div>
        </div>

        <div class="space-y-3">
            <h1 class="text-7xl font-extrabold text-primary tracking-tight">404</h1>
            <h2 class="text-2xl font-bold text-primary">System Node Connection Lost</h2>
            <p class="text-on-surface-variant max-w-md mx-auto text-sm leading-relaxed">
                The digital certification path or electrical documentation layout you are looking for does not exist or has been shifted permanently.
            </p>
        </div>

        <div class="pt-4 flex flex-col sm:flex-row gap-4 justify-center items-center">
            <a href="{{ route('home') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-primary text-white font-semibold px-6 py-3 rounded-xl hover:bg-primary/90 transition-all duration-200 hover:shadow-lg active:scale-95">
                <span class="material-symbols-outlined text-sm">home</span>
                Return to Website
            </a>
            
            <a href="{{ route('contact') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 border border-outline-variant text-primary font-semibold px-6 py-3 rounded-xl hover:bg-primary/5 transition-all duration-200">
                <span class="material-symbols-outlined text-sm">support_agent</span>
                Report Issue
            </a>
        </div>

        <p class="text-xs text-gray-400 font-medium pt-8">© 2026 ElectroCert Industrial Platform Safety Core.</p>
    </div>

</body>
</html>