
<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Register | ElectroCert</title>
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
                    "label-xs": ["Inter"],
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
                    "label-xs": ["12px", {"lineHeight": "16px", "fontWeight": "600"}],
                    "display-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                    "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "500"}],
                    "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}]
            }
          },
        },
      }
    </script>
<style>
        .glass-header {
            background: rgba(250, 248, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .dark .glass-header {
            background: rgba(25, 27, 35, 0.85);
        }
        .input-inner-shadow {
            box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.05);
        }
        .indigo-shadow {
            box-shadow: 0px 4px 12px rgba(30, 64, 175, 0.05);
        }
    </style>
</head>
<body class="bg-background text-on-background font-body-md transition-colors duration-300">
<!-- Top Navigation Shell (Suppressed for transactional intent but keeping brand identity) -->
<header class="fixed top-0 left-0 w-full z-50 flex justify-between items-center px-margin-mobile md:px-margin-desktop py-4 glass-header">
<div class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed">
            ElectroCert
        </div>
<div class="flex items-center gap-4">
<button class="p-2 text-primary hover:text-primary-container transition-colors" onclick="document.documentElement.classList.toggle('dark')">
<span class="material-symbols-outlined">dark_mode</span>
</button>
<span class="material-symbols-outlined text-primary">help</span>
</div>
</header>
<main class="min-h-screen flex flex-col md:flex-row pt-16">
<!-- Brand/Visual Side (Desktop Only) -->
<div class="hidden md:flex md:w-1/2 relative overflow-hidden bg-primary items-center justify-center p-2xl">
<div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>
<div class="relative z-10 max-w-lg text-white">
<h1 class="font-display-lg text-display-lg mb-lg">Precision engineering for your certifications.</h1>
<p class="font-body-lg text-body-lg opacity-90 mb-xl">Join the industry standard for electrical safety documentation and compliance management.</p>
<div class="grid grid-cols-2 gap-lg">
<div class="p-lg rounded-xl bg-white/10 backdrop-blur-md border border-white/20">
<span class="material-symbols-outlined mb-sm" style="font-variation-settings: 'FILL' 1;">verified</span>
<p class="font-label-md text-label-md">Industry Standard</p>
</div>
<div class="p-lg rounded-xl bg-white/10 backdrop-blur-md border border-white/20">
<span class="material-symbols-outlined mb-sm" style="font-variation-settings: 'FILL' 1;">security</span>
<p class="font-label-md text-label-md">Secure Vault</p>
</div>
</div>
</div>
<!-- Dynamic Background Image -->
<img class="absolute inset-0 object-cover opacity-30 mix-blend-overlay w-full h-full" data-alt="A high-angle, cinematic view of a modern, clean industrial laboratory with engineers working on complex electrical systems. The scene is illuminated by cool blue and white surgical lighting, creating a professional and high-end industrial aesthetic. The atmosphere is precise and technologically advanced, echoing a sophisticated SaaS platform for electrical certification. Deep navy shadows and bright highlights emphasize the professional, reliable nature of the ElectroCert brand." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBv_vpgstDVYrZCRiO5frx3U9bnLIT0a03bDqBZXZlDIMjLCQgIQ_LdrYcEj7IgmlAu8UvgGoF0sSR9hM62GHiGypzQDMaPpS54ssUqTw8XPCZfWXZU8O6Ce1Xi4vz5FhnZts8qCvlor6P82iBm-5Amg0Lg26YspL-4K0taVEyOXYhq3ur3MOHm_Njixu5K0rRje9jOwCnZNNyXRsD7Q72h0puKJreVWPzqmNmYgNdjHj3Ov41OCaag3ddZSLl8hUBuNh5k8wzP1Qo2"/>
</div>
<!-- Form Side -->
<div class="w-full md:w-1/2 flex items-center justify-center p-margin-mobile md:p-2xl bg-surface-container-lowest dark:bg-inverse-surface">
<div class="w-full max-w-md">
<div class="mb-xl text-center md:text-left">
<h2 class="font-headline-md text-headline-md text-on-surface mb-xs">Create Account</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Start your professional certification journey today.</p>
</div>
@if ($errors->any())
    <div class="mb-4 text-red-500">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form method="POST" action="{{ route('register') }}" class="space-y-lg">
    @csrf
<!-- Full Name -->
<div class="space-y-xs">
<label class="font-label-md text-label-md text-on-surface-variant block" for="name">Full Name</label>
<div class="relative group">
<span class="absolute left-md top-1/2 -translate-y-1/2 material-symbols-outlined text-outline">person</span>
<input
    id="name"
    name="name"
    type="text"
    value="{{ old('name') }}"
    required
    autocomplete="name"
    placeholder="John Doe"
    class="w-full pl-12 pr-4 py-3 bg-surface border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition-all input-inner-shadow outline-none text-on-surface"
/>
</div>
</div>
<!-- Email -->
<div class="space-y-xs">
<label class="font-label-md text-label-md text-on-surface-variant block" for="email">Email Address</label>
<div class="relative group">
<span class="absolute left-md top-1/2 -translate-y-1/2 material-symbols-outlined text-outline">mail</span>
<input
    id="email"
    name="email"
    type="email"
    value="{{ old('email') }}"
    required
    autocomplete="username"
    placeholder="john@company.com"
    class="w-full pl-12 pr-4 py-3 bg-surface border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition-all input-inner-shadow outline-none text-on-surface"
/>
</div>
</div>
<!-- Passwords Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-lg">
<div class="space-y-xs">
<label class="font-label-md text-label-md text-on-surface-variant block" for="password">Password</label>
<div class="relative group">
<span class="absolute left-md top-1/2 -translate-y-1/2 material-symbols-outlined text-outline">lock</span>
<input
    id="password"
    name="password"
    type="password"
    required
    autocomplete="new-password"
    placeholder="••••••••"
    class="w-full pl-12 pr-4 py-3 bg-surface border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition-all input-inner-shadow outline-none text-on-surface"
/>
</div>
</div>
<div class="space-y-xs">
<label class="font-label-md text-label-md text-on-surface-variant block" for="confirm_password">Confirm Password</label>
<div class="relative group">
<span class="absolute left-md top-1/2 -translate-y-1/2 material-symbols-outlined text-outline">shield</span>
<input
    id="password_confirmation"
    name="password_confirmation"
    type="password"
    required
    autocomplete="new-password"
    placeholder="••••••••"
    class="w-full pl-12 pr-4 py-3 bg-surface border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition-all input-inner-shadow outline-none text-on-surface"
/>
</div>
</div>
</div>
<!-- Terms & Conditions -->
<div class="flex items-center gap-md">
<div class="flex items-center h-5">
<input class="w-5 h-5 border border-outline-variant rounded bg-surface-container text-primary focus:ring-primary cursor-pointer" id="terms" type="checkbox"/>
</div>
<label class="font-body-sm text-body-sm text-on-surface-variant" for="terms">
                            I agree to the <a class="text-primary hover:underline" href="#">Terms &amp; Conditions</a> and <a class="text-primary hover:underline" href="#">Privacy Policy</a>.
                        </label>
</div>
<!-- Primary Action -->
<button type="submit">
    Create Account
</button>
<!-- Divider -->
<div class="relative py-md">
<div class="absolute inset-0 flex items-center">
<div class="w-full border-t border-outline-variant opacity-50"></div>
</div>
<div class="relative flex justify-center">
<span class="bg-surface-container-lowest dark:bg-inverse-surface px-md text-on-surface-variant font-label-md text-label-md">Or sign up with</span>
</div>
</div>
    <!-- Social Action -->
    <button
    type="button"
    onclick="window.location='{{ route('googlelogin') }}'"
    class="w-full py-4 bg-surface border border-outline-variant text-on-surface font-label-md text-label-md rounded-lg hover:bg-surface-container transition-all flex items-center justify-center gap-md active:scale-[0.98]">

    <svg class="w-5 h-5" viewBox="0 0 24 24">
        ...
    </svg>

    Sign up with Google
</button>

</form>
<div class="mt-2xl text-center">
<p class="font-body-md text-body-md text-on-surface-variant">
                        Already have an account? <a class="text-primary font-bold hover:underline"  href="{{ route('login') }}">Log in</a>
</p>
</div>
</div>
</div>
</main>
<!-- Footer Shell -->
<footer class="w-full py-8 px-margin-mobile md:px-margin-desktop flex flex-col md:flex-row justify-between items-center gap-4 bg-transparent">
<div class="font-label-md text-label-md font-semibold text-primary">
            ElectroCert
        </div>
<div class="flex gap-lg">
<a class="text-on-surface-variant dark:text-outline-variant font-label-md text-label-md hover:text-primary transition-colors" href="{{route('services')}}">Services</a>
<a class="text-on-surface-variant dark:text-outline-variant font-label-md text-label-md hover:text-primary transition-colors" href="{{route('about')}}">About</a>
<a class="text-on-surface-variant dark:text-outline-variant font-label-md text-label-md hover:text-primary transition-colors" href="{{route('contact')}}">Help Center</a>
</div>
<div class="text-on-surface-variant dark:text-outline-variant font-label-md text-label-md opacity-80">
            © 2024 ElectroCert. All rights reserved.
        </div>
</footer>
<script>
        // Simple password visibility toggle could go here
        // Micro-interaction for input fields
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.querySelector('.material-symbols-outlined').classList.add('text-primary');
            });
            input.addEventListener('blur', () => {
                input.parentElement.querySelector('.material-symbols-outlined').classList.remove('text-primary');
            });
        });
    </script>
</body></html>