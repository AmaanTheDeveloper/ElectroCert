<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>500 - Internal Server Error | ElectroCert</title>
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&amp;family=JetBrains+Mono:wght@100..800&amp;display=swap" rel="stylesheet"/>
    
    <script id="tailwind-config">
          tailwind.config = {
            theme: {
              extend: {
                colors: {
                    "primary": "#003441",
                    "primary-container": "#0f4c5c",
                    "secondary": "#735c00",
                    "on-secondary": "#ffffff",
                    "background": "#fcf9f4",
                    "surface-container-low": "#f6f3ee",
                    "on-surface-variant": "#40484b",
                    "outline-variant": "#c0c8cb"
                },
                fontFamily: {
                    "sans": ["Geist"],
                    "mono": ["JetBrains Mono"]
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
<body class="font-sans min-h-screen flex items-center justify-center p-6 selection:bg-secondary/30 bg-background">

    <div class="max-w-2xl w-full text-center space-y-8 px-4">
        
        <div class="relative inline-flex items-center justify-center w-32 h-32 bg-primary/5 rounded-3xl border border-outline-variant/30 shadow-sm">
            <span class="material-symbols-outlined text-primary text-[64px] animate-pulse">bolt</span>
            
            <div class="absolute -top-1 -right-1 w-4 h-4 bg-secondary rounded-full animate-ping"></div>
            <div class="absolute -bottom-1 -left-1 w-3 h-3 bg-red-600 rounded-full"></div>
        </div>

        <div class="space-y-3">
            <div class="font-mono text-xs text-secondary uppercase tracking-[0.25em] font-bold">Error Code: 500</div>
            <h1 class="text-4xl md:text-5xl font-extrabold text-primary tracking-tight leading-tight">
                Internal Grid <br class="hidden sm:inline"/>Interruption Detected
            </h1>
            <p class="text-on-surface-variant max-w-lg mx-auto text-base leading-relaxed">
                The automated laboratory core or main database pipeline experienced a heavy synchronization loop failure. Don't worry, your data session is securely backed up.
            </p>
        </div>

        <div class="bg-surface-container-low border border-outline-variant/40 rounded-xl p-4 text-left font-mono text-xs text-primary max-w-md mx-auto shadow-inner space-y-1">
            <div class="flex items-center gap-2 text-secondary font-bold">
                <span class="w-2 h-2 rounded-full bg-secondary"></span> 
                System Diagnostics:
            </div>
            <div class="text-on-surface-variant opacity-80 pt-1">Target: Database Connection Pool</div>
            <div class="text-on-surface-variant opacity-80">State: Handshake Timeout (Intercepted)</div>
        </div>

        <div class="pt-4 flex flex-col sm:flex-row gap-4 justify-center items-center">
            <button onclick="window.location.reload();" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-primary text-white font-bold px-8 py-3.5 rounded-xl hover:bg-primary-container transition-all duration-300 shadow-md hover:shadow-xl active:scale-[0.98]">
                <span class="material-symbols-outlined text-sm">refresh</span>
                Reload Platform
            </a>
            
            <a href="{{ route('home') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 border border-outline-variant bg-white text-primary font-bold px-8 py-3.5 rounded-xl hover:bg-primary/5 transition-all duration-300 active:scale-[0.98]">
                <span class="material-symbols-outlined text-sm">grid_view</span>
                Return Home
            </a>
        </div>

        <div class="pt-8 border-t border-outline-variant/20 max-w-xs mx-auto">
            <p class="text-[11px] text-gray-400 font-mono uppercase tracking-wider">ElectroCert Security Cluster v2.6</p>
        </div>
    </div>

</body>
</html>