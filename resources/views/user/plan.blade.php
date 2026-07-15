@extends('user.nav')
@section('user')

<main class="pt-32 pb-24 px-margin-mobile md:px-margin-desktop max-w-[1440px] mx-auto">
    <header class="text-center mb-16 space-y-4">
        <h1 class="font-display-lg text-display-lg text-primary">Precision Certification Plans</h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto">
            Scalable compliance infrastructure designed for high-voltage testing facilities and industrial engineering firms.
        </p>
    </header>

<div class="w-full max-w-container-max mx-auto px-4 mt-6">
    @if(session('error'))
        <div class="flex items-center gap-3 p-4 mb-4 text-sm text-red-800 rounded-2xl bg-red-50 border border-red-200 shadow-sm animate-fade-in animate-duration-300" role="alert">
            <span class="material-symbols-outlined text-red-500 font-bold">cancel</span>
            <div>
                <span class="font-bold">Action Blocked:</span> {{ session('error') }}
            </div>
        </div>
    @endif

    @if(session('success'))
        <div class="flex items-center gap-3 p-4 mb-4 text-sm text-emerald-800 rounded-2xl bg-emerald-50 border border-emerald-200 shadow-sm" role="alert">
            <span class="material-symbols-outlined text-emerald-500 font-bold">check_circle</span>
            <div>
                <span class="font-bold">Success:</span> {{ session('success') }}
            </div>
        </div>
    @endif
</div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter mb-24">
        
        <div class="glass-card p-8 border border-outline-variant/50 rounded-xl flex flex-col h-full shadow-sm">
            <div class="mb-8">
                <span class="font-label-sm text-label-sm uppercase text-outline">Starter</span>
                <h2 class="font-headline-lg text-headline-lg text-primary mt-2">Basic</h2>
                <div class="flex items-baseline gap-1 mt-4">
                    <span class="text-headline-lg font-headline-lg">PKR 350</span>
                    <span class="text-on-surface-variant font-body-md">/month</span>
                </div>
            </div>
            <ul class="space-y-4 flex-grow mb-8">
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-[20px]" data-icon="check_circle">check_circle</span>
                    <span class="text-on-surface">50 Device Testing Limit</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-[20px]" data-icon="check_circle">check_circle</span>
                    <span class="text-on-surface">Standard Dashboard Access</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-[20px]" data-icon="check_circle">check_circle</span>
                    <span class="text-on-surface">Digital Certificate Downloads</span>
                </li>
                <li class="flex items-center gap-3 opacity-40">
                    <span class="material-symbols-outlined text-[20px]" data-icon="cancel">cancel</span>
                    <span class="text-on-surface">Real-time Device Tracking</span>
                </li>
            </ul>
            <a href="{{ route('subscribe.form', 1) }}" class="w-full py-3 text-center border-2 border-primary text-primary font-button text-button rounded-lg hover:bg-primary/5 transition-all block">
                Choose Basic
            </a>
        </div>

        <div class="premium-gold-border p-8 rounded-xl flex flex-col h-full shadow-lg scale-105 relative z-10 bg-white">
            <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-secondary text-on-secondary px-4 py-1 rounded-full text-label-sm font-label-sm uppercase tracking-widest shadow-md">
                Most Popular
            </div>
            <div class="mb-8">
                <span class="font-label-sm text-label-sm uppercase text-secondary">Advanced</span>
                <h2 class="font-headline-lg text-headline-lg text-primary mt-2">Professional</h2>
                <div class="flex items-baseline gap-1 mt-4">
                    <span class="text-headline-lg font-headline-lg">PKR 700</span>
                    <span class="text-on-surface-variant font-body-md">/month</span>
                </div>
            </div>
            <ul class="space-y-4 flex-grow mb-8">
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-secondary text-[20px]" data-icon="check_circle" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                    <span class="text-on-surface font-semibold">500 Device Testing Limit</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-secondary text-[20px]" data-icon="check_circle" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                    <span class="text-on-surface">Advanced Analytics Dashboard</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-secondary text-[20px]" data-icon="check_circle" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                    <span class="text-on-surface">GPS Device Tracking</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-secondary text-[20px]" data-icon="check_circle" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                    <span class="text-on-surface">Priority Email Support</span>
                </li>
            </ul>
            <a href="{{ route('subscribe.form', 3) }}" class="w-full py-3 text-center bg-secondary text-on-secondary font-button text-button rounded-lg hover:brightness-110 shadow-md active:scale-[0.98] transition-all block">
                Elevate to Pro
            </a>
        </div>

        <div class="glass-card p-8 border border-outline-variant/50 rounded-xl flex flex-col h-full shadow-sm">
            <div class="mb-8">
                <span class="font-label-sm text-label-sm uppercase text-outline">Industrial</span>
                <h2 class="font-headline-lg text-headline-lg text-primary mt-2">Enterprise</h2>
                <div class="flex items-baseline gap-1 mt-4">
                    <span class="text-headline-lg font-headline-lg">PKR 1200</span>
                </div>
               
            </div>
            <ul class="space-y-4 flex-grow mb-8">
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-[20px]" data-icon="check_circle">check_circle</span>
                    <span class="text-on-surface">Unlimited Testing Capacity</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-[20px]" data-icon="check_circle">check_circle</span>
                    <span class="text-on-surface">White-label Portal</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-[20px]" data-icon="check_circle">check_circle</span>
                    <span class="text-on-surface">Dedicated Account Engineer</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-[20px]" data-icon="check_circle">check_circle</span>
                    <span class="text-on-surface">ISO 17025 Compliance Suite</span>
                </li>
            </ul>
            <a href="{{ route('subscribe.form', 2) }}" class="w-full py-3 text-center bg-primary text-on-primary font-button text-button rounded-lg hover:opacity-90 transition-all block">
                Buy Plan
            </a>
        </div>
    </div>

    <section class="mt-32">
        <div class="text-center mb-12">
            <h3 class="font-headline-lg text-headline-lg text-primary">Feature Breakdown</h3>
            <p class="text-on-surface-variant font-body-md mt-2">Compare technical specifications across all tiers</p>
        </div>
        <div class="overflow-hidden border border-outline-variant rounded-xl glass-card">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container">
                        <th class="p-6 font-button text-button text-primary border-b border-outline-variant">Feature</th>
                        <th class="p-6 font-button text-button text-primary border-b border-outline-variant">Basic</th>
                        <th class="p-6 font-button text-button text-secondary border-b border-outline-variant bg-secondary-fixed/10">Professional</th>
                        <th class="p-6 font-button text-button text-primary border-b border-outline-variant">Enterprise</th>
                    </tr>
                </thead>
                <tbody class="font-body-md text-on-surface">
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="p-6 border-b border-outline-variant">Device Testing Limit</td>
                        <td class="p-6 border-b border-outline-variant">50 Units / Mo</td>
                        <td class="p-6 border-b border-outline-variant bg-secondary-fixed/5 font-semibold">500 Units / Mo</td>
                        <td class="p-6 border-b border-outline-variant">Unlimited</td>
                    </tr>
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="p-6 border-b border-outline-variant">Dashboard Access</td>
                        <td class="p-6 border-b border-outline-variant">Standard View</td>
                        <td class="p-6 border-b border-outline-variant bg-secondary-fixed/5">Advanced Analytics</td>
                        <td class="p-6 border-b border-outline-variant">Custom BI Integration</td>
                    </tr>
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="p-6 border-b border-outline-variant">Device Tracking</td>
                        <td class="p-6 border-b border-outline-variant">—</td>
                        <td class="p-6 border-b border-outline-variant bg-secondary-fixed/5">Real-time GPS</td>
                        <td class="p-6 border-b border-outline-variant">Multi-region Fleet Mgmt</td>
                    </tr>
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="p-6 border-b border-outline-variant">Certificate Downloads</td>
                        <td class="p-6 border-b border-outline-variant">PDF (Manual)</td>
                        <td class="p-6 border-b border-outline-variant bg-secondary-fixed/5">Bulk Automated PDF</td>
                        <td class="p-6 border-b border-outline-variant">API-driven generation</td>
                    </tr>
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="p-6 border-b border-outline-variant">Support Level</td>
                        <td class="p-6 border-b border-outline-variant">48h Email</td>
                        <td class="p-6 border-b border-outline-variant bg-secondary-fixed/5 font-semibold">Priority 4h Response</td>
                        <td class="p-6 border-b border-outline-variant">24/7 Phone &amp; Technical</td>
                    </tr>
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="p-6 border-b border-outline-variant">API Access</td>
                        <td class="p-6 border-b border-outline-variant">Read-only</td>
                        <td class="p-6 border-b border-outline-variant bg-secondary-fixed/5">Standard API</td>
                        <td class="p-6 border-b border-outline-variant">Full SDK + Webhooks</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-32 relative overflow-hidden rounded-3xl p-16 bg-primary text-on-primary">
        <div class="relative z-10 max-w-2xl">
            <h2 class="font-display-lg text-display-lg mb-6">Need a custom lab configuration?</h2>
            <p class="font-body-lg text-body-lg opacity-80 mb-10">Our engineers can build a tailored certification environment that fits your specific ISO requirements and testing volume perfectly.</p>
            <div class="flex flex-wrap gap-4">
                <button class="px-8 py-4 bg-secondary text-on-secondary font-button text-button rounded-xl hover:scale-105 transition-transform">Schedule Engineering Call</button>
                <button class="px-8 py-4 border-2 border-on-primary/30 text-on-primary font-button text-button rounded-xl hover:bg-on-primary/10 transition-colors">View Compliance Docs</button>
            </div>
        </div>
        <div class="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-l from-primary-container to-transparent opacity-50 pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-secondary/10 rounded-full blur-3xl"></div>
    </section>
</main>

@endsection