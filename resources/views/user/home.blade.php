@extends('user.nav')
@section('user')

<style>
    /* Smooth page scroll */
    html {
        scroll-behavior: smooth;
    }
    /* Init state for scroll animation */
    .reveal {
        opacity: 0;
        transform: translateY(40px);
        transition: all 0.8s cubic-bezier(0.21, 1.02, 0.43, 1.01);
    }
    /* Active state when element enters viewport */
    .reveal.active {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<section class="relative min-h-screen flex items-center pt-20 overflow-hidden bg-primary">
    <div class="absolute inset-0 opacity-20 pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-br from-primary via-primary-container to-tertiary"></div>
        <div class="absolute inset-0 animate-pulse" style="background-image: radial-gradient(circle at 2px 2px, rgba(255,255,255,0.05) 1px, transparent 0); background-size: 40px 40px; animation-duration: 8s;"></div>
    </div>
    <div class="container mx-auto px-margin-mobile md:px-margin-desktop relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <div class="transition-all duration-1000 transform translate-y-0 opacity-100 ease-out">
            <span class="inline-block font-label-sm text-label-sm text-secondary-fixed bg-secondary-fixed/10 border border-secondary-fixed/20 px-3 py-1 rounded-full mb-6 animate-bounce" style="animation-duration: 3s;">ISO 17025 ACCREDITED LABS</span>
            <h1 class="font-display-lg text-display-lg md:text-[64px] leading-tight text-white mb-6">
                Trusted Electrical Device <br/><span class="text-secondary-fixed">Testing & Certification</span> Platform
            </h1>
            <p class="font-body-lg text-body-lg text-white/80 mb-10 max-w-xl">
                Automate testing workflows, track device status, manage certifications, and ensure compliance through a centralized, high-precision industrial platform.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('register') }}" class="font-button text-button bg-secondary-container text-on-secondary-container px-8 py-4 rounded-lg shadow-lg hover:bg-secondary-fixed hover:scale-105 transition-all duration-300 active:scale-[0.98] inline-block">
                    Get Started
                </a>
                <a href="#pricing-section" class="font-button text-button border border-white/30 text-white px-8 py-4 rounded-lg hover:bg-white/10 hover:scale-105 transition-all duration-300 backdrop-blur-sm active:scale-[0.98] inline-block">
                    View Plans
                </a>
            </div>
        </div>
        
        <div class="relative hidden lg:block transition-all duration-1000 delay-300 transform translate-y-0 opacity-100">
            <div class="aspect-square bg-white/5 rounded-3xl border border-white/10 glass-panel overflow-hidden relative shadow-2xl">
                <img alt="Industrial Lab" class="w-full h-full object-cover mix-blend-overlay opacity-60 hover:scale-110 transition-transform duration-700" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCUVqLJ3hGHVplzwQugz0f-F1_7LASlpzDWtsGV6KBpGhFeAQ4BaBO-ug3TU0TbISeqg9xKMFkHimRXci8DCLTczUUfr_sfQ4zcBDACLV66hP2hWLR-jsn2I9asNkbGuUp4EDEuX0UBD_5gydXrqtEvxup7bFvm9WM2MXp93JJZmi54eyTerELFISQ-TOCxPjMOXyhaK_gkYCD5uGS6Ls1cdGWPePqi9-F-j1xCHGl9MJHzHhLftjNNyftk0k3b446c97MUCGin0h8"/>
                <div class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent"></div>
                <div class="absolute bottom-8 left-8 right-8 p-6 bg-white/10 backdrop-blur-md rounded-xl border border-white/20">
                    <div class="flex justify-between items-end mb-4">
                        <div>
                            <p class="text-white/60 font-label-sm text-label-sm">CURRENT TEST STATUS</p>
                            <p class="text-white font-headline-md text-headline-md">Batch #9042-X</p>
                        </div>
                        <span class="bg-secondary-container text-on-secondary-container font-label-sm text-label-sm px-3 py-1 rounded animate-pulse">VERIFIED</span>
                    </div>
                    <div class="w-full bg-white/20 h-1.5 rounded-full overflow-hidden">
                        <div class="bg-secondary-fixed h-full transition-all duration-1000 ease-out width-load" style="width: 92%;"></div>
                    </div>
                </div>
            </div>
            <div class="absolute -top-6 -right-6 w-32 h-32 bg-secondary-fixed/20 blur-3xl rounded-full"></div>
            <div class="absolute -bottom-10 -left-10 w-48 h-48 bg-primary-fixed/20 blur-3xl rounded-full"></div>
        </div>
    </div>
</section>

<section class="py-16 bg-surface border-b border-outline-variant/30 overflow-hidden">
    <div class="container mx-auto px-margin-mobile md:px-margin-desktop reveal">
        <p class="text-center font-label-sm text-label-sm text-on-surface-variant mb-10 tracking-widest uppercase">PIONEERS IN COMPLIANCE TRUST OUR LABS</p>
        <div class="flex flex-wrap justify-center gap-12 md:gap-24 opacity-40 grayscale contrast-125">
            <span class="font-headline-md text-headline-md hover:opacity-100 hover:scale-110 transition-all duration-300 cursor-pointer">VOLTEDGE</span>
            <span class="font-headline-md text-headline-md hover:opacity-100 hover:scale-110 transition-all duration-300 cursor-pointer">AMPHERO</span>
            <span class="font-headline-md text-headline-md hover:opacity-100 hover:scale-110 transition-all duration-300 cursor-pointer">OHMGRID</span>
            <span class="font-headline-md text-headline-md hover:opacity-100 hover:scale-110 transition-all duration-300 cursor-pointer">TESLITE</span>
            <span class="font-headline-md text-headline-md hover:opacity-100 hover:scale-110 transition-all duration-300 cursor-pointer">CIRCUITY</span>
        </div>
    </div>
</section>

<section class="py-24 bg-background">
    <div class="container mx-auto px-margin-mobile md:px-margin-desktop">
        <div class="text-center max-w-3xl mx-auto mb-16 reveal">
            <h2 class="font-headline-lg text-headline-lg text-primary mb-4">Precision Engineering, Seamless Workflow</h2>
            <p class="font-body-lg text-body-lg text-on-surface-variant">We bring order to the complexity of industrial testing through a unified digital interface designed for engineers.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
            <div class="md:col-span-8 bg-surface-container rounded-xl p-10 border border-outline-variant/20 reveal hover:shadow-lg transition-all duration-300">
                <span class="material-symbols-outlined text-primary text-4xl mb-6 animate-spin" style="animation-duration: 4s;" data-icon="engineering">engineering</span>
                <h3 class="font-headline-md text-headline-md text-primary mb-4">Automated Testing Pipelines</h3>
                <p class="text-on-surface-variant mb-8 max-w-lg">Configure complex logic-based testing sequences that trigger automatically once equipment is docked. Reduce human error by 99.9%.</p>
                <div class="overflow-hidden rounded-lg">
                    <img alt="Pipeline" class="w-full h-64 object-cover hover:scale-105 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAUHd7NQN3_44Ni4-Gh8NGnDM97HxoFE27QBsbUG2uSsJYhvMCBfjF9NKRAiPQuwRNFtKTZxhPRWbbwK0-cpfy06RzIwc9MeX_p2mO7ltkvTg4SKjKKK89BzRYvhP72DVqNPxLKXuUpHiEBIoJxBgXTj4kQuaPIPgVfqSpgst7aVPGX4WB5tKdREDEooNn-jZCADT3zpPwTe1Jk3RCGe0ZU92oLz4KMS5HOKWAhwtJX9afe13NYWLtJ6-WaJO_pVJxtr1ssAb75P-k"/>
                </div>
            </div>
            <div class="md:col-span-4 bg-primary text-on-primary rounded-xl p-10 flex flex-col justify-between border border-primary-container reveal hover:shadow-xl transition-all duration-300">
                <div>
                    <span class="material-symbols-outlined text-secondary-fixed text-4xl mb-6" data-icon="verified">verified</span>
                    <h3 class="font-headline-md text-headline-md mb-4">ISO 17025 Compliance</h3>
                    <p class="text-on-primary/80">Every test is timestamped, signed, and encrypted to meet global regulatory standards automatically.</p>
                </div>
                <div class="mt-8 pt-8 border-t border-white/10">
                    <a class="flex items-center gap-2 font-button text-button text-secondary-fixed hover:gap-4 transition-all duration-300" href="#">
                        Learn about compliance <span class="material-symbols-outlined" data-icon="arrow_forward">arrow_forward</span>
                    </a>
                </div>
            </div>
            <div class="md:col-span-4 bg-white rounded-xl p-8 border border-outline-variant shadow-sm reveal hover:shadow-md transition-all">
                <span class="material-symbols-outlined text-primary text-3xl mb-4" data-icon="analytics">analytics</span>
                <h4 class="font-headline-md text-headline-md text-primary mb-2">Real-time Analytics</h4>
                <p class="text-on-surface-variant">Monitor voltage fluctuations and thermal signatures in real-time with zero latency.</p>
            </div>
            <div class="md:col-span-4 bg-white rounded-xl p-8 border border-outline-variant shadow-sm reveal hover:shadow-md transition-all" style="transition-delay: 0.1s">
                <span class="material-symbols-outlined text-primary text-3xl mb-4" data-icon="cloud_sync">cloud_sync</span>
                <h4 class="font-headline-md text-headline-md text-primary mb-2">Cloud Archive</h4>
                <p class="text-on-surface-variant">Instant access to 10+ years of testing history across all your regional laboratories.</p>
            </div>
            <div class="md:col-span-4 bg-white rounded-xl p-8 border border-outline-variant shadow-sm reveal hover:shadow-md transition-all" style="transition-delay: 0.2s">
                <span class="material-symbols-outlined text-primary text-3xl mb-4" data-icon="security">security</span>
                <h4 class="font-headline-md text-headline-md text-primary mb-2">Enterprise Security</h4>
                <p class="text-on-surface-variant">Biometric integration and role-based access for sensitive device protocols.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-24 bg-surface-container-low">
    <div class="container mx-auto px-margin-mobile md:px-margin-desktop">
        <h2 class="font-headline-lg text-headline-lg text-center text-primary mb-16 reveal">The Path to Certification</h2>
        <div class="relative">
            <div class="hidden md:block absolute top-1/2 left-0 w-full h-px bg-outline-variant -translate-y-1/2"></div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 relative">
                <div class="bg-white p-8 rounded-xl border border-outline-variant shadow-sm z-10 reveal hover:-translate-y-2 transition-transform duration-300">
                    <div class="w-12 h-12 bg-primary text-on-primary rounded-full flex items-center justify-center font-headline-md text-headline-md mb-6">1</div>
                    <h4 class="font-headline-md text-headline-md text-primary mb-2">Registration</h4>
                    <p class="text-on-surface-variant text-sm">Onboard devices and define test parameters via the central console.</p>
                </div>
                <div class="bg-white p-8 rounded-xl border border-outline-variant shadow-sm z-10 reveal hover:-translate-y-2 transition-transform duration-300" style="transition-delay: 0.1s">
                    <div class="w-12 h-12 bg-primary text-on-primary rounded-full flex items-center justify-center font-headline-md text-headline-md mb-6">2</div>
                    <h4 class="font-headline-md text-headline-md text-primary mb-2">Simulation</h4>
                    <p class="text-on-surface-variant text-sm">Stress test your devices against 40+ international safety protocols.</p>
                </div>
                <div class="bg-white p-8 rounded-xl border border-outline-variant shadow-sm z-10 reveal hover:-translate-y-2 transition-transform duration-300" style="transition-delay: 0.2s">
                    <div class="w-12 h-12 bg-primary text-on-primary rounded-full flex items-center justify-center font-headline-md text-headline-md mb-6">3</div>
                    <h4 class="font-headline-md text-headline-md text-primary mb-2">Verification</h4>
                    <p class="text-on-surface-variant text-sm">Certified engineers review data and validate performance metrics.</p>
                </div>
                <div class="bg-white p-8 rounded-xl border border-outline-variant shadow-sm z-10 reveal hover:-translate-y-2 transition-transform duration-300" style="transition-delay: 0.3s">
                    <div class="w-12 h-12 bg-secondary text-on-secondary rounded-full flex items-center justify-center font-headline-md text-headline-md mb-6">4</div>
                    <h4 class="font-headline-md text-headline-md text-primary mb-2">Certification</h4>
                    <p class="text-on-surface-variant text-sm">Instant generation of blockchain-verified compliance documents.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-24 bg-background overflow-hidden">
    <div class="container mx-auto px-margin-mobile md:px-margin-desktop">
        <div class="flex flex-col lg:flex-row gap-16 items-center">
            <div class="lg:w-1/2 reveal">
                <h2 class="font-display-lg text-headline-lg text-primary mb-6">Next-Gen Lab <br/>Automation Modules</h2>
                <p class="font-body-lg text-body-lg text-on-surface-variant mb-10">Deploy industrial-grade automation across your facilities with modular components that plug directly into your existing hardware ecosystem.</p>
                <div class="space-y-6">
                    <div class="p-4 bg-white rounded-lg border-l-4 border-primary shadow-sm hover:translate-x-3 transition-transform duration-300 cursor-pointer">
                        <h5 class="font-button text-button text-primary">Predictive Thermal Fault Detection</h5>
                        <p class="text-sm text-on-surface-variant">Uses AI to catch heat signatures before failure occurs.</p>
                    </div>
                    <div class="p-4 bg-white/50 rounded-lg border-l-4 border-outline-variant shadow-sm hover:translate-x-3 transition-transform duration-300 cursor-pointer">
                        <h5 class="font-button text-button text-on-surface-variant">Auto-Calibration Engine</h5>
                        <p class="text-sm text-on-surface-variant">Ensures equipment precision daily without manual input.</p>
                    </div>
                    <div class="p-4 bg-white/50 rounded-lg border-l-4 border-outline-variant shadow-sm hover:translate-x-3 transition-transform duration-300 cursor-pointer">
                        <h5 class="font-button text-button text-on-surface-variant">Remote Relay Management</h5>
                        <p class="text-on-surface-variant text-sm">Toggle physical hardware from the browser securely.</p>
                    </div>
                </div>
            </div>
            <div class="lg:w-1/2 relative reveal" style="transition-delay: 0.2s">
                <img alt="Lab Automation" class="rounded-3xl shadow-2xl border border-outline-variant/30" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBrOX3f97bNF3Km-mYQS7hQ6g2h18kQXI-dEdEWrOUJB3ik6KYi0KmGjQ2fODFPDwj6bOqPLB4a9ACBkoSuRMh5lpO9ZhdXc2kpBqJd7rFtlXIQYRCHPTvbx1WmqGzkmlL5Tqtb2kLUzN8XWn7jD2dalgGQtAQwUwP1AmssSbR5Ww5FiBUIl1ml7gtSLre_dCsCv8WXhWain_MtM4JYNRP6r1SOS0p3ywpLBnksu8WG87uo3lbT2rzOQxKToUJ-cCco4jUU0mffASo"/>
                <div class="absolute -top-10 -right-10 bg-secondary-container p-6 rounded-2xl shadow-xl hidden md:block animate-bounce" style="animation-duration: 5s;">
                    <p class="font-label-sm text-label-sm text-on-secondary-fixed-variant">UPTIME STATUS</p>
                    <p class="font-headline-lg text-headline-lg text-secondary">99.99%</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-24 bg-primary text-on-primary">
    <div class="container mx-auto px-margin-mobile md:px-margin-desktop">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter text-center">
            <div class="reveal">
                <p class="font-display-lg text-display-lg text-secondary-fixed mb-2">10k+</p>
                <p class="font-label-sm text-label-sm tracking-widest text-on-primary/60">TESTS COMPLETED MONTHLY</p>
            </div>
            <div class="reveal" style="transition-delay: 0.1s">
                <p class="font-display-lg text-display-lg text-secondary-fixed mb-2">500+</p>
                <p class="font-label-sm text-label-sm tracking-widest text-on-primary/60">GLOBAL ENTERPRISE PARTNERS</p>
            </div>
            <div class="reveal" style="transition-delay: 0.2s">
                <p class="font-display-lg text-display-lg text-secondary-fixed mb-2">99.9%</p>
                <p class="font-label-sm text-label-sm tracking-widest text-on-primary/60">COMPLIANCE ACCURACY RATE</p>
            </div>
        </div>
    </div>
</section>

<section class="py-24 bg-surface">
    <div class="container mx-auto px-margin-mobile md:px-margin-desktop reveal">
        <div class="bg-white rounded-3xl p-12 md:p-20 shadow-xl border border-outline-variant/30 relative overflow-hidden">
            <span class="material-symbols-outlined text-secondary-fixed/40 text-[120px] absolute -top-10 -left-10 select-none" data-icon="format_quote">format_quote</span>
            <div class="relative z-10">
                <div class="flex gap-1 mb-8">
                    <span class="material-symbols-outlined text-secondary" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
                    <span class="material-symbols-outlined text-secondary" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
                    <span class="material-symbols-outlined text-secondary" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
                    <span class="material-symbols-outlined text-secondary" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
                    <span class="material-symbols-outlined text-secondary" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
                </div>
                <p class="font-headline-lg text-headline-lg text-primary mb-10 italic">"ElectroCert has fundamentally changed how we handle R&D. What used to take weeks of manual documentation now happens in seconds. The accuracy and the speed are unparalleled in the industrial sector."</p>
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-surface-container rounded-full overflow-hidden">
                        <img alt="Testimonial" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDaMniPc6I4yOd_fCLISwgwhndkc-uniENikE6yT7DF1jmaswkD-FFrbCdrTK8GQmmKBO0WpNXCYsmM31iqWp94AgP_6J1RmSajVjzGnyZXNrgot4mhmrP5cbq2g271Xb0Z9T5DNaUeYzJG036zbfE50_OrhxNEwYdDhdp_C1n5OS31ZHH9D5YjMvqvLg_hymeN468JwC16mcp43eD70BWPebYiRXKvWH4T8bQd9t7vL845Ym8ccPqZMkvp8msjCMzOzCHtmIOjMQw"/>
                    </div>
                    <div>
                        <p class="font-button text-button text-primary">Dr. Marcus Sterling</p>
                        <p class="text-sm text-on-surface-variant">VP of Engineering, AmpHero Industrial</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="pricing-section" class="py-24 bg-background">
    <div class="container mx-auto px-margin-mobile md:px-margin-desktop">
        <h2 class="font-headline-lg text-headline-lg text-center text-primary mb-4 reveal">Scaled for Innovation</h2>
        <p class="font-body-lg text-body-lg text-center text-on-surface-variant max-w-2xl mx-auto mb-12 reveal">
            Scalable compliance infrastructure designed for high-voltage testing facilities and industrial engineering firms.
        </p>

        <div class="w-full max-w-5xl mx-auto mb-8">
            @if(session('error'))
                <div class="flex items-center gap-3 p-4 mb-4 text-sm text-red-800 rounded-2xl bg-red-50 border border-red-200 shadow-sm animate-fade-in" role="alert">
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

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter items-stretch">
            
            <div class="p-8 rounded-xl border border-outline-variant bg-white flex flex-col reveal hover:shadow-lg transition-shadow duration-300">
                <p class="font-label-sm text-label-sm text-primary mb-2 uppercase">Starter</p>
                <p class="font-display-lg text-headline-lg text-primary mb-6">PKR 350<span class="text-sm font-body-md text-on-surface-variant">/mo</span></p>
                <ul class="space-y-4 mb-10 flex-grow">
                    <li class="flex items-center gap-2 text-sm"><span class="material-symbols-outlined text-primary" data-icon="check_circle">check_circle</span> 50 Device Testing Limit</li>
                    <li class="flex items-center gap-2 text-sm"><span class="material-symbols-outlined text-primary" data-icon="check_circle">check_circle</span> Standard Dashboard Access</li>
                    <li class="flex items-center gap-2 text-sm"><span class="material-symbols-outlined text-primary" data-icon="check_circle">check_circle</span> Digital Certificate Downloads</li>
                    <li class="flex items-center gap-2 text-sm opacity-40"><span class="material-symbols-outlined text-[20px]" data-icon="cancel">cancel</span> <span class="line-through">Real-time Device Tracking</span></li>
                </ul>
                <a href="{{ route('subscribe.form', 1) }}" class="w-full py-3 text-center rounded-lg border-2 border-primary text-primary font-button text-button hover:bg-primary/5 transition-all block mt-auto">Get Started</a>
            </div>
            
            <div class="p-8 rounded-xl border-2 border-secondary-fixed bg-primary text-on-primary flex flex-col relative reveal hover:shadow-2xl transition-all duration-300 md:scale-[1.02]">
                <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-secondary text-on-secondary px-4 py-1 rounded-full text-label-sm font-label-sm uppercase tracking-widest shadow-md animate-pulse">MOST POPULAR</div>
                <p class="font-label-sm text-label-sm text-secondary-fixed mb-2 uppercase">Professional</p>
                <p class="font-display-lg text-headline-lg mb-6 text-white">PKR 700<span class="text-sm font-body-md text-white/60">/mo</span></p>
                <ul class="space-y-4 mb-10 flex-grow">
                    <li class="flex items-center gap-2 text-sm"><span class="material-symbols-outlined text-secondary-fixed" data-icon="check_circle">check_circle</span> Unlimited Device Testing</li>
                    <li class="flex items-center gap-2 text-sm"><span class="material-symbols-outlined text-secondary-fixed" data-icon="check_circle">check_circle</span> ISO-Compliant Automation Modules</li>
                    <li class="flex items-center gap-2 text-sm"><span class="material-symbols-outlined text-secondary-fixed" data-icon="check_circle">check_circle</span> Advanced Thermal Signature Analytics</li>
                    <li class="flex items-center gap-2 text-sm"><span class="material-symbols-outlined text-secondary-fixed" data-icon="check_circle">check_circle</span> 24/7 Premium Priority Support</li>
                </ul>
                <a href="{{ route('subscribe.form', 2) }}" class="w-full py-3 text-center rounded-lg bg-secondary-container text-on-secondary-container font-button text-button hover:bg-secondary-fixed transition-all metallic-edge block mt-auto">Choose Pro</a>
            </div>
            
            <div class="p-8 rounded-xl border border-outline-variant bg-white flex flex-col reveal hover:shadow-lg transition-shadow duration-300">
                <p class="font-label-sm text-label-sm text-primary mb-2 uppercase">Corporate</p>
                <p class="font-display-lg text-headline-lg text-primary mb-6">PKR 1200<span class="text-sm font-body-md text-on-surface-variant">/mo</span></p>
                <ul class="space-y-4 mb-10 flex-grow">
                    <li class="flex items-center gap-2 text-sm"><span class="material-symbols-outlined text-primary" data-icon="check_circle">check_circle</span> On-Premise Infrastructure Hosting</li>
                    <li class="flex items-center gap-2 text-sm"><span class="material-symbols-outlined text-primary" data-icon="check_circle">check_circle</span> Dedicated Lab Hardware Integration</li>
                    <li class="flex items-center gap-2 text-sm"><span class="material-symbols-outlined text-primary" data-icon="check_circle">check_circle</span> Custom REST API & Webhooks</li>
                    <li class="flex items-center gap-2 text-sm"><span class="material-symbols-outlined text-primary" data-icon="check_circle">check_circle</span> Dedicated Technical Account Manager</li>
                </ul>
                <a href="{{ route('subscribe.form', 3) }}" class="w-full py-3 text-center rounded-lg border-2 border-primary text-primary font-button text-button hover:bg-primary/5 transition-all block mt-auto">Contact Sales</a>
            </div>

        </div>
    </div>
</section>

<section class="py-24 bg-surface-container-low">
    <div class="container mx-auto px-margin-mobile md:px-margin-desktop max-w-4xl">
        <h2 class="font-headline-lg text-headline-lg text-center text-primary mb-16 reveal">Frequently Asked Questions</h2>
        <div class="space-y-4 mb-20 reveal">
            <details class="group bg-white border border-outline-variant rounded-xl" open>
                <summary class="flex justify-between items-center p-6 cursor-pointer list-none">
                    <span class="font-button text-button text-primary">How do you ensure ISO 17025 compliance?</span>
                    <span class="material-symbols-outlined transition-transform group-open:rotate-180" data-icon="expand_more">expand_more</span>
                </summary>
                <div class="px-6 pb-6 text-on-surface-variant">
                    Our platform records every interaction in an immutable audit trail. We utilize hardware-level timestamping and digital signatures for all data points generated during the testing process.
                </div>
            </details>
            <details class="group bg-white border border-outline-variant rounded-xl">
                <summary class="flex justify-between items-center p-6 cursor-pointer list-none">
                    <span class="font-button text-button text-primary">Can we integrate our existing hardware?</span>
                    <span class="material-symbols-outlined transition-transform group-open:rotate-180" data-icon="expand_more">expand_more</span>
                </summary>
                <div class="px-6 pb-6 text-on-surface-variant">
                    Yes, ElectroCert provides a robust REST API and industrial bus connectors (Modbus, Profinet) to link your current oscilloscopes and testing rigs to our cloud dashboard.
                </div>
            </details>
        </div>
        <div class="bg-primary rounded-3xl p-12 text-center text-on-primary shadow-2xl relative overflow-hidden reveal">
            <div class="relative z-10">
                <h3 class="font-headline-lg text-headline-lg mb-4">Ready to automate your lab?</h3>
                <p class="text-white/80 mb-10 max-w-lg mx-auto">Get in touch with our engineering team for a technical walkthrough of the platform and a custom quote.</p>
                <div class="flex flex-wrap justify-center gap-4">
                    <button class="bg-secondary-container text-on-secondary-container px-8 py-3 rounded-lg font-button text-button hover:bg-secondary-fixed hover:scale-105 transition-all duration-300 metallic-edge">Contact Engineering</button>
                    <button class="bg-white/10 border border-white/20 px-8 py-3 rounded-lg font-button text-button hover:bg-white/20 hover:scale-105 transition-all duration-300">Schedule Demo</button>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const reveals = document.querySelectorAll(".reveal");

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("active");
                }
            });
        }, {
            threshold: 0.15 
        });

        reveals.forEach(reveal => {
            observer.observe(reveal);
        });
    });
</script>

@endsection