<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>ElectroCert | Industrial Services</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&amp;family=JetBrains+Mono:wght@100..800&amp;display=swap" rel="stylesheet"/>
    
    <script id="tailwind-config">
          tailwind.config = {
            darkMode: "class",
            theme: {
              extend: {
                "colors": {
                        "on-tertiary": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "on-tertiary-fixed-variant": "#2c4a5c",
                        "on-background": "#1c1c19",
                        "surface-container-high": "#ebe8e3",
                        "on-secondary-container": "#745c00",
                        "tertiary-container": "#2b495b",
                        "secondary-container": "#fed65b",
                        "on-tertiary-container": "#99b8cc",
                        "on-error-container": "#93000a",
                        "on-secondary-fixed-variant": "#574500",
                        "on-primary-fixed": "#001f28",
                        "tertiary": "#123343",
                        "on-surface-variant": "#40484b",
                        "on-primary-fixed-variant": "#114d5d",
                        "error-container": "#ffdad6",
                        "on-surface": "#1c1c19",
                        "on-primary-container": "#87bbce",
                        "error": "#ba1a1a",
                        "surface-tint": "#306576",
                        "inverse-primary": "#9acee1",
                        "surface-variant": "#e5e2dd",
                        "on-error": "#ffffff",
                        "surface-container": "#f0ede9",
                        "primary-container": "#0f4c5c",
                        "surface-container-highest": "#e5e2dd",
                        "background": "#fcf9f4",
                        "on-secondary-fixed": "#241a00",
                        "tertiary-fixed-dim": "#accbe0",
                        "surface-container-low": "#f6f3ee",
                        "surface": "#fcf9f4",
                        "secondary-fixed-dim": "#e9c349",
                        "outline-variant": "#c0c8cb",
                        "inverse-surface": "#31302d",
                        "tertiary-fixed": "#c8e7fd",
                        "secondary-fixed": "#ffe088",
                        "primary": "#003441",
                        "outline": "#70787c",
                        "surface-dim": "#dcdad5",
                        "primary-fixed-dim": "#9acee1",
                        "inverse-on-surface": "#f3f0eb",
                        "on-primary": "#ffffff",
                        "primary-fixed": "#b6ebfe",
                        "on-tertiary-fixed": "#001e2d",
                        "surface-bright": "#fcf9f4",
                        "secondary": "#735c00",
                        "on-secondary": "#ffffff"
                },
                "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                },
                "spacing": {
                        "base": "8px",
                        "gutter": "24px",
                        "container-max": "1440px",
                        "margin-desktop": "64px",
                        "margin-mobile": "20px",
                        "margin-tablet": "32px"
                },
                "fontFamily": {
                        "headline-lg-mobile": ["Geist"],
                        "body-md": ["Geist"],
                        "label-sm": ["JetBrains Mono"],
                        "headline-md": ["Geist"],
                        "body-lg": ["Geist"],
                        "button": ["Geist"],
                        "display-lg": ["Geist"],
                        "headline-lg": ["Geist"]
                },
                "fontSize": {
                        "headline-lg-mobile": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "label-sm": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "500"}],
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                        "button": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600"}],
                        "display-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "600"}]
                }
              },
            },
          }
        </script>
    <style>
          body { background-color: #fcf9f4; color: #1c1c19; scroll-behavior: smooth; }
          .glass-card { backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); }
          .metallic-edge { box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.4); }
          .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
          .premium-gradient { background: linear-gradient(135deg, #735c00 0%, #ffe088 100%); }
          .hero-mask { mask-image: linear-gradient(to bottom, black 70%, transparent 100%); }
        </style>
</head>
<body class="font-body-md text-body-md bg-background selection:bg-secondary/30">

<header class="fixed top-0 w-full z-50 bg-white/80 backdrop-blur-xl border-b border-outline-variant/30 shadow-sm">
    <div class="flex justify-between items-center px-5 md:px-10 h-20">

        <span class="text-2xl font-bold text-primary">
            ElectroCert
        </span>

        <nav class="hidden lg:flex gap-6 items-center">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-primary border-b-2 border-primary pb-1' : 'text-gray-600' }}">Home</a>
            <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'text-primary border-b-2 border-primary pb-1' : 'text-gray-600' }}">Services</a>
            <a href="{{ route('plan') }}" class="{{ request()->routeIs('plan') ? 'text-primary border-b-2 border-primary pb-1' : 'text-gray-600' }}">Plan</a>
            <a href="{{ route('verify') }}" class="{{ request()->routeIs('verify') ? 'text-primary border-b-2 border-primary pb-1' : 'text-gray-600' }}">Verification</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-primary border-b-2 border-primary pb-1' : 'text-gray-600' }}">About</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-primary border-b-2 border-primary pb-1' : 'text-gray-600' }}">Contact</a>
            
            @auth
                @if(auth()->user()->status === 'active' && auth()->user()->plan_expiry && \Carbon\Carbon::parse(auth()->user()->plan_expiry)->isFuture())
                    <a href="{{ route('user.dashboard') }}" class="text-secondary font-bold border-b-2 border-secondary pb-1 animate-pulse">
                        Dashboard
                    </a>
                @endif
            @endauth
        </nav>

        <div class="hidden md:flex items-center gap-4">
            @auth
                <a href="{{ route('profile.show') }}" class="text-gray-700 hover:text-primary font-medium">
                    Profile
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 border border-outline rounded-lg text-gray-700 hover:bg-error/10 hover:text-error transition-all font-button text-button">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-gray-700 hover:text-primary font-medium">Login</a>
                <a href="{{ route('register') }}" class="px-4 py-2 bg-primary text-on-primary rounded-lg hover:bg-primary/90 transition-all font-button text-button shadow-sm">
                    Get Started
                </a>
            @endauth
        </div>

        <button id="menuBtn" class="lg:hidden text-2xl text-primary focus:outline-none">
            ☰
        </button>
    </div>

    <div id="mobileMenu" class="hidden lg:hidden bg-white border-t border-outline-variant/30 px-5 py-4 space-y-3 shadow-inner">
        <a href="{{ route('home') }}" class="block py-2 text-gray-600 hover:text-primary">Home</a>
        <a href="{{ route('services') }}" class="block py-2 text-gray-600 hover:text-primary">Services</a>
        <a href="{{ route('plan') }}" class="block py-2 text-gray-600 hover:text-primary">Plan</a>
        <a href="{{ route('verify') }}" class="block py-2 text-gray-600 hover:text-primary">Verification</a>
        <a href="{{ route('about') }}" class="block py-2 text-gray-600 hover:text-primary">About</a>
        <a href="{{ route('contact') }}" class="block py-2 text-gray-600 hover:text-primary">Contact</a>
        
        @auth
            @if(auth()->user()->status === 'active' && auth()->user()->plan_expiry && \Carbon\Carbon::parse(auth()->user()->plan_expiry)->isFuture())
                <a href="{{ route('user.dashboard') }}" class="block py-2 text-secondary font-bold bg-secondary/10 px-3 rounded-lg">
                    ⭐ Dashboard
                </a>
            @endif
            <hr class="border-outline-variant/30">
            <a href="{{ route('profile.show') }}" class="block py-2 text-gray-600">Profile</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left py-2 text-error font-medium">Logout</button>
            </form>
        @else
            <hr class="border-outline-variant/30">
            <a href="{{ route('login') }}" class="block py-2 text-gray-600">Login</a>
            <a href="{{ route('register') }}" class="block text-center py-2 bg-primary text-on-primary rounded-lg font-button text-button">Get Started</a>
        @endauth
    </div>
</header>

<div class="pt-20">
    @yield('user')
</div>

<footer class="w-full py-margin-desktop px-margin-desktop grid grid-cols-1 md:grid-cols-4 gap-gutter bg-surface-container-low dark:bg-surface-container-lowest border-t border-outline-variant">
    <div class="col-span-1 md:col-span-1">
        <span class="text-headline-md font-headline-md text-primary dark:text-primary-fixed-dim block mb-4">ElectroCert</span>
        <p class="font-body-md text-body-md text-on-surface-variant max-w-xs">High-fidelity industrial certification and laboratory automation systems.</p>
    </div>
    <div>
        <h4 class="font-button text-button text-primary mb-6">Services</h4>
        <ul class="space-y-3">
            <li><a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary transition-opacity opacity-80 hover:opacity-100" href="{{ route('services') }}">Testing Protocols</a></li>
            <li><a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary transition-opacity opacity-80 hover:opacity-100" href="{{ route('verify') }}">Verification Hub</a></li>
            <li><a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary transition-opacity opacity-80 hover:opacity-100" href="{{ route('plan') }}">Lab Automation</a></li>
        </ul>
    </div>
    <div>
        <h4 class="font-button text-button text-primary mb-6">Legal & Company</h4>
        <ul class="space-y-3">
            <li><a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary transition-opacity opacity-80 hover:opacity-100" href="{{ route('about') }}">About System</a></li>
            <li><a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary transition-opacity opacity-80 hover:opacity-100" href="{{ route('contact') }}">Contact Support</a></li>
            <li><a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary transition-opacity opacity-80 hover:opacity-100" href="{{ route('services') }}">ISO 17025 Compliance</a></li>
        </ul>
    </div>
    <div>
        <h4 class="font-button text-button text-primary mb-6">Connect</h4>
        <div class="flex gap-4">
            <a class="w-10 h-10 rounded-full bg-primary/5 flex items-center justify-center hover:bg-primary/10 transition-colors" href="{{ route('home') }}">
                <span class="material-symbols-outlined text-primary">hub</span>
            </a>
            <a class="w-10 h-10 rounded-full bg-primary/5 flex items-center justify-center hover:bg-primary/10 transition-colors" href="{{ route('contact') }}">
                <span class="material-symbols-outlined text-primary">lan</span>
            </a>
        </div>
        <p class="mt-8 font-body-md text-body-md text-outline">© 2026 ElectroCert Industrial Labs. All rights reserved.</p>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 100);
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        const cards = document.querySelectorAll('.reveal-on-scroll, .group');
        cards.forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.6s cubic-bezier(0.16, 1, 0.3, 1)';
            observer.observe(card);
        });
    });
</script>

<script>
    const btn = document.getElementById('menuBtn');
    const menu = document.getElementById('mobileMenu');

    btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
    });
</script>

</body>
</html>