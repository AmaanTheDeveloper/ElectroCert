<div {{ $attributes->merge(['class' => 'flex items-center gap-3']) }} style="display: inline-flex; align-items: center; gap: 10px; font-family: 'Inter', system-ui, -apple-system, sans-serif;">
    <!-- Electrocet Custom Tech Emblem SVG -->
    <svg class="h-9 w-auto" style="height: 36px; width: auto;" viewBox="0 0 500 500" fill="none" xmlns="http://w3.org">
        <defs>
            <!-- Premium Sky Blue to Indigo Tech Gradients -->
            <linearGradient id="electrocetGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#0284c7" />
                <stop offset="100%" stop-color="#0369a1" />
            </linearGradient>
            <linearGradient id="energyArcGrad" x1="0%" y1="100%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#38bdf8" />
                <stop offset="100%" stop-color="#0284c7" />
            </linearGradient>
            <filter id="softGlow" x="-10%" y="-10%" width="120%" height="120%">
                <feDropShadow dx="0" dy="8" stdDeviation="12" flood-color="#0284c7" flood-opacity="0.15"/>
            </filter>
        </defs>

        <!-- Outer Tech Orbital Ring -->
        <circle cx="250" cy="250" r="210" stroke="url(#energyArcGrad)" stroke-width="24" stroke-linecap="round" stroke-dasharray="900 300" transform="rotate(-45 250 250)" filter="url(#softGlow)" />
        
        <!-- Inner Core Diamond/Hexagon Node -->
        <path d="M250 80 L400 210 L400 290 L250 420 L100 290 L100 210 Z" fill="url(#electrocetGrad)" />
        
        <!-- Central Sharp Electric Bolt Symbol -->
        <path d="M275 140 L160 270 L245 270 L225 360 L340 230 L255 230 Z" fill="#ffffff" />
        
        <!-- Micro Circuit Node Accents -->
        <circle cx="250" cy="40" r="16" fill="#38bdf8" />
        <circle cx="460" cy="250" r="16" fill="#0284c7" />
    </svg>

    <!-- Electrocet Typography (Optional text right next to icon) -->
    <span style="font-weight: 800; font-size: 20px; color: #0f172a; letter-spacing: -0.03em;">
        electro<span style="color: #0284c7;">cet</span>
    </span>
</div>
