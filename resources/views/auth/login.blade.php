
<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Login | ElectroCert</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "error-container": "#ffdad6",
                        "on-secondary": "#ffffff",
                        "on-primary": "#ffffff",
                        "surface-container-low": "#f3f3fe",
                        "secondary-fixed": "#dde1ff",
                        "on-error-container": "#93000a",
                        "tertiary": "#943700",
                        "primary-fixed-dim": "#b4c5ff",
                        "primary-fixed": "#dbe1ff",
                        "primary-container": "#2563eb",
                        "tertiary-fixed-dim": "#ffb596",
                        "surface-variant": "#e1e2ed",
                        "background": "#faf8ff",
                        "surface-container-high": "#e7e7f3",
                        "inverse-on-surface": "#f0f0fb",
                        "on-secondary-container": "#00217a",
                        "on-tertiary-fixed": "#360f00",
                        "on-secondary-fixed-variant": "#173bab",
                        "on-secondary-fixed": "#001453",
                        "on-tertiary-fixed-variant": "#7d2d00",
                        "secondary-container": "#708cfd",
                        "tertiary-fixed": "#ffdbcd",
                        "on-primary-fixed": "#00174b",
                        "on-primary-container": "#eeefff",
                        "surface-tint": "#0053db",
                        "secondary-fixed-dim": "#b8c4ff",
                        "surface-bright": "#faf8ff",
                        "on-error": "#ffffff",
                        "inverse-surface": "#2e3039",
                        "tertiary-container": "#bc4800",
                        "secondary": "#3755c3",
                        "surface-container": "#ededf9",
                        "on-surface": "#191b23",
                        "on-background": "#191b23",
                        "surface-dim": "#d9d9e5",
                        "outline-variant": "#c3c6d7",
                        "inverse-primary": "#b4c5ff",
                        "on-surface-variant": "#434655",
                        "surface": "#faf8ff",
                        "on-tertiary-container": "#ffede6",
                        "primary": "#004ac6",
                        "surface-container-highest": "#e1e2ed",
                        "on-tertiary": "#ffffff",
                        "outline": "#737686",
                        "on-primary-fixed-variant": "#003ea8",
                        "error": "#ba1a1a",
                        "surface-container-lowest": "#ffffff"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "2xl": "48px",
                        "xl": "32px",
                        "margin-mobile": "16px",
                        "xs": "4px",
                        "margin-desktop": "40px",
                        "gutter": "24px",
                        "lg": "24px",
                        "3xl": "64px",
                        "md": "16px",
                        "unit": "4px",
                        "sm": "8px"
                    },
                    "fontFamily": {
                        "body-md": ["Inter"],
                        "headline-sm": ["Inter"],
                        "headline-md": ["Inter"],
                        "display-lg-mobile": ["Inter"],
                        "display-lg": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-md": ["Inter"],
                        "body-sm": ["Inter"]
                    },
                    "fontSize": {
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "headline-sm": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                        "headline-md": ["24px", {"lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                        "display-lg-mobile": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "display-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                        "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "500"}],
                        "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}]
                    }
                }
            }
        }
    </script>
<style>
        .glass-panel {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }
        .dark .glass-panel {
            background: rgba(25, 27, 35, 0.85);
            border: 1px solid rgba(115, 118, 134, 0.2);
        }
        .indigo-shadow {
            box-shadow: 0px 4px 12px rgba(30, 64, 175, 0.05);
        }
        .mesh-gradient {
            background-color: #004ac6;
            background-image: 
                radial-gradient(at 0% 0%, #3755c3 0, transparent 50%), 
                radial-gradient(at 50% 0%, #0053db 0, transparent 50%), 
                radial-gradient(at 100% 0%, #708cfd 0, transparent 50%);
        }
    </style>
</head>
<body class="bg-background text-on-background font-body-md transition-colors duration-300">
<main class="min-h-screen flex flex-col md:flex-row overflow-hidden">
<!-- Left Section: Branding & Imagery (Hidden on mobile scroll, sticky on desktop) -->
<section class="hidden md:flex relative w-1/2 mesh-gradient items-center justify-center p-xl overflow-hidden">
<div class="absolute inset-0 opacity-20">
<img alt="High-end industrial electrical infrastructure" class="w-full h-full object-cover grayscale mix-blend-overlay" data-alt="A high-end industrial photography shot showing complex electrical infrastructure with blue neon highlights and brushed steel surfaces. The lighting is dramatic, emphasizing precision engineering and technical excellence. The style is modern minimalist with a cool-toned color palette of deep navy, slate gray, and electric blue, conveying a sense of trustworthiness and high-tech certification standards." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBstd8gN4n305n8KdkRHmAqjqb69uQ4E5JdksAzb9BiUjmxiaAAuYeJVf1fInFKuDT9-TymeiH390A55rz3ePQjRqhhG8HiJUf9e3Oaufp7Bb7UkqIpmkb79RtDusEZanIJByW3i3f6iNsjanlkITyfBUbVqRESDvdLebbCUcngq77Y2oLNOJt-Yz1HQWf_m4N0U7VegsH-k5vXACUKspC2s_xukqm-zPJoz-lX8sGv07gJZwHjgyINkP8drAYoQUbI1XnL-cu9YbUp"/>
</div>
<div class="relative z-10 max-w-lg text-on-primary">
<div class="flex items-center gap-sm mb-lg">
<span class="material-symbols-outlined text-[48px]" style="font-variation-settings: 'FILL' 1;">verified_user</span>
<h1 class="font-headline-md text-headline-md font-bold tracking-tight text-white">ElectroCert</h1>
</div>
<h2 class="font-display-lg text-display-lg mb-md leading-tight text-white">Precision in Every Connection.</h2>
<p class="font-body-lg text-body-lg text-primary-fixed opacity-90">
                    The industry standard for electrical certification and compliance management. Secure your workflow with engineered reliability.
                </p>
</div>
<!-- Subtle Grid Pattern Overlay -->
<div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(circle, #ffffff 1px, transparent 1px); background-size: 40px 40px;"></div>
</section>
<!-- Right Section: Login Form -->
<section class="flex-1 flex flex-col items-center justify-center p-margin-mobile md:p-margin-desktop bg-surface-container-lowest relative">
<!-- Mobile Header -->
<div class="md:hidden w-full max-w-md mb-xl flex items-center justify-between">
<div class="flex items-center gap-xs">
<span class="material-symbols-outlined text-primary text-[32px]" style="font-variation-settings: 'FILL' 1;">verified_user</span>
<span class="font-headline-sm text-headline-sm font-bold text-primary">ElectroCert</span>
</div>
<button class="p-sm rounded-full hover:bg-surface-container transition-colors" onclick="document.documentElement.classList.toggle('dark')">
<span class="material-symbols-outlined text-on-surface-variant">dark_mode</span>
</button>
</div>
<!-- Desktop Dark Mode Toggle (Absolute) -->
<div class="hidden md:block absolute top-xl right-xl">
<button class="p-sm rounded-full hover:bg-surface-container transition-colors" onclick="document.documentElement.classList.toggle('dark')">
<span class="material-symbols-outlined text-on-surface-variant">dark_mode</span>
</button>
</div>
<!-- Form Card -->
<div class="w-full max-w-[440px] glass-panel p-xl rounded-xl indigo-shadow animate-in fade-in slide-in-from-bottom-4 duration-700">
<header class="mb-xl">
<h3 class="font-headline-md text-headline-md text-on-surface mb-xs">Welcome Back</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Enter your credentials to access your certification dashboard.</p>
</header>

@if ($errors->any())
    <div class="mb-4 text-red-500">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('login') }}" class="space-y-lg">
    @csrf
<!-- Email Input -->
<div class="space-y-xs">
<label class="font-label-md text-label-md text-on-surface-variant block" for="email">Email Address</label>
<div class="relative group">
<span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-outline text-[20px] group-focus-within:text-primary transition-colors">mail</span>
<input
    id="email"
    name="email"
    type="email"
    value="{{ old('email') }}"
    required
    autocomplete="username"
    placeholder="name@company.com"
    class="w-full pl-12 pr-4 py-3 bg-surface border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition-all input-inner-shadow outline-none text-on-surface"
/>
</div>
</div>
<!-- Password Input -->
<div class="space-y-xs">
<div class="flex justify-between items-center">
<label class="font-label-md text-label-md text-on-surface-variant" for="password">Password</label>
<a class="font-label-md text-label-md text-primary hover:underline" href="{{ route('password.request') }}">Forgot Password?</a>
</div>
<div class="relative group">
<span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-outline text-[20px] group-focus-within:text-primary transition-colors">lock</span>
<input
    id="password"
    name="password"
    type="password"
    required
    autocomplete="current-password"
    placeholder="••••••••"
    class="w-full pl-12 pr-12 py-3 bg-surface border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition-all input-inner-shadow outline-none text-on-surface"
/>
<button class="absolute right-md top-1/2 -translate-y-1/2 text-outline hover:text-on-surface transition-colors" type="button">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
</div>
<!-- Remember Me -->
<div class="flex items-center gap-sm">
<input
    id="remember_me"
    name="remember"
    type="checkbox"
/>
<label class="font-body-sm text-body-sm text-on-surface-variant cursor-pointer select-none" for="remember">Remember me for 30 days</label>
</div>
<!-- Primary Action -->
<button type="submit">
    Sign In
</button>
<!-- Divider -->
<div class="relative flex items-center py-sm">
<div class="flex-grow border-t border-outline-variant"></div>
<span class="flex-shrink mx-md font-label-xs text-label-xs text-outline uppercase tracking-widest">or continue with</span>
<div class="flex-grow border-t border-outline-variant"></div>
</div>
<!-- Social Login -->
<button
    type="button"
    onclick="window.location='{{ route('googlelogin') }}'"
    class="w-full flex items-center justify-center gap-sm py-3 bg-surface-container-lowest border border-outline-variant text-on-surface font-label-md text-label-md rounded-lg hover:bg-surface-container transition-all active:scale-[0.98]">

    <svg class="w-5 h-5" viewBox="0 0 24 24">
        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
    </svg>

    Continue with Google
</button>
</form>
<footer class="mt-xl pt-lg border-t border-outline-variant/30 text-center">
<p class="font-body-sm text-body-sm text-on-surface-variant">
                        Don't have an account? 
                        <a class="text-primary font-semibold hover:underline" href="{{route('register')}}">Sign up</a>
</p>
</footer>
</div>
<!-- Branding / Legal in small print -->
<div class="mt-2xl text-center">
<p class="font-label-xs text-label-xs text-outline">
                    © 2024 ElectroCert. Enterprise Grade Certification Security.
                </p>
</div>
</section>
</main>
<script>
        // Micro-interaction for password toggle
        const passwordInput = document.getElementById('password');
        const toggleBtn = passwordInput.nextElementSibling;
        
        toggleBtn.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            toggleBtn.innerHTML = `<span class="material-symbols-outlined text-[20px]">${type === 'password' ? 'visibility' : 'visibility_off'}</span>`;
        });

        // Simple button active state effect
        document.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('mousedown', () => btn.classList.add('scale-95'));
            btn.addEventListener('mouseup', () => btn.classList.remove('scale-95'));
            btn.addEventListener('mouseleave', () => btn.classList.remove('scale-95'));
        });
    </script>
</body></html>