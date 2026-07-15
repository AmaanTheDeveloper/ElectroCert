@extends('user.nav')
@section('user')

<style>
    /* Kahin bhi horizontal scroll na aaye */
    html, body {
        overflow-x: hidden;
    }
    /* Base State: Shuru mein elements chupe honge aur thode niche honge */
    .reveal-on-scroll {
        opacity: 0;
        transform: translateY(40px);
        transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }
    /* Active State: Jab scroll karke wahan pahuchein toh ye class add ho jaye */
    .reveal-on-scroll.is-visible {
        opacity: 1;
        transform: translateY(0);
    }
    /* Delay Classes taaki cards ek ek karke aayein (Staggered effect) */
    .delay-100 { transition-delay: 100ms; }
    .delay-200 { transition-delay: 200ms; }
    .delay-300 { transition-delay: 300ms; }
</style>

<main class="bg-background min-h-screen">
    <section class="relative h-[614px] flex items-center overflow-hidden bg-primary-container">
        <div class="absolute inset-0 z-0">
            <img alt="Industrial Laboratory Background" class="w-full h-full object-cover opacity-20 transition-transform duration-[10000ms] ease-out scale-105 hover:scale-100" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA3ninfV_lv-iHNSfi_ykMWanYVyo4aer0bTvuevuuAI8i6cqNLaAXz104r_xPMrDrfUjZwdjI164ensoO1jNxNz3t3EzK7iJf2gDI1DPzf7GTgEulWcp1v1SlU3lq5JQVA2hpit3S9l4PAdM01cLsr69gfO0S0BbPMVhOCmLFLX68Nfs_O7c68hAwy6Q1RW-yVS4I4aEyGqog_ZYDyuQih6Ms0N1_JaxMi00TmH86o47ZWAcUhSjSqSSdHp13VXJY7uIRRzAKwjWU"/>
        </div>
        <div class="relative z-10 px-6 md:px-12 max-w-4xl mx-auto md:mx-0 reveal-on-scroll is-visible">
            <span class="font-label-sm text-sm text-secondary uppercase tracking-[0.2em] mb-4 block font-bold">Precision Engineering</span>
            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6 leading-tight">World-Class Industrial <br/>Certification Services</h1>
            <p class="text-lg text-white/80 max-w-2xl mb-8">
                Ensuring operational excellence through rigorous testing protocols, real-time verification, and compliance management tailored for enterprise industrial ecosystems.
            </p>
            <a href="{{ route('plan') }}" class="inline-block bg-secondary text-white font-bold px-8 py-4 rounded-lg shadow-lg hover:bg-secondary/90 transition-all duration-300 hover:shadow-xl active:scale-[0.98]">
                Get Certified Now
            </a>
        </div>
    </section>

    <section class="px-6 md:px-12 py-24 bg-surface-container-low">
        <div class="text-center mb-16 reveal-on-scroll">
            <h2 class="text-3xl md:text-5xl font-bold text-primary mb-4">Our Specialized Testing Framework</h2>
            <p class="text-outline max-w-2xl mx-auto">Standardized validation pipelines complying with international regulatory safety metrics.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="reveal-on-scroll group relative bg-white border border-outline-variant/30 rounded-xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 flex flex-col h-full">
                <div class="h-48 overflow-hidden relative">
                    <img alt="Electrical Device Testing" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBJAxnOdtM1A8A9Fxl4Ct_BXMklbOYPaC1Ihd1cH6d67kF3qRDZwZU9wluMLHVYWSkkCe0MBk5EsWFNtCkx1xcwFaXKT76JCURE6spBoQFdUgzKpKxXsRGuZXzqnddgqrmZ7LTRxH66qReCee0pZ8HZs80MJ8GD1cz4YEV1gs3NZCRQAtV4XL8TWKcvh00FHrRH_eDNEHTuHtnWpOC4GwJkw7vj8fWra4uMVukDYZaQByAIN1nir100oF2x_GBwzg8HOGHTbYWoUNs"/>
                    <div class="absolute inset-0 bg-primary/10 group-hover:bg-transparent transition-colors duration-500"></div>
                </div>
                <div class="p-8 flex flex-col flex-grow">
                    <span class="material-symbols-outlined text-primary mb-4 text-[32px] transition-transform duration-300 group-hover:scale-110">electrical_services</span>
                    <h3 class="text-xl font-bold text-primary mb-3">Electrical Device Testing</h3>
                    <p class="text-sm text-outline mb-8 flex-grow">Comprehensive diagnostic evaluations for specialized industrial devices, ensuring peak performance under peak loads.</p>
                    <a href="{{ route('services') }}" class="flex items-center justify-between w-full px-5 py-3 border border-secondary text-secondary font-semibold rounded-lg hover:bg-secondary hover:text-white transition-all duration-300">
                        View Protocols
                        <span class="material-symbols-outlined text-sm transition-transform duration-300 group-hover:translate-x-1">arrow_forward</span>
                    </a>
                </div>
            </div>

            <div class="reveal-on-scroll delay-100 group relative bg-white border border-outline-variant/30 rounded-xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 flex flex-col h-full">
                <div class="h-48 overflow-hidden relative">
                    <img alt="Switchgear Testing" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDOnn0J5e_K3KaD5jYI4_Tpcu_sAlu5ox8zrTnQHDcJQNGBYe3YCkfwxEvMsLdypHnMwE_FzNhFYgTKZk6Mn8GIjzeyq-ZjrQ6L7WEOV9GVfP7LTc0_6mu0R4TFoASUsbjpNdz3kJGB8bcMOutYCaKiLlzsBnFYqVqQG-Mt3dqgHM1he1rY47kysnXubLhPjqmapIYKbS34Ay0xPnZ1REBZKiqxnm3calG5jqUYRNZmnKBX_XrxhAqigmzkPtwnUvXPxvoXM1qLjAI"/>
                    <div class="absolute inset-0 bg-primary/10 group-hover:bg-transparent transition-colors duration-500"></div>
                </div>
                <div class="p-8 flex flex-col flex-grow">
                    <span class="material-symbols-outlined text-primary mb-4 text-[32px] transition-transform duration-300 group-hover:scale-110">settings_input_component</span>
                    <h3 class="text-xl font-bold text-primary mb-3">Switchgear Testing</h3>
                    <p class="text-sm text-outline mb-8 flex-grow">High-voltage switchgear assessment including insulation resistance, contact resistance, and circuit breaker timing.</p>
                    <a href="{{ route('services') }}" class="flex items-center justify-between w-full px-5 py-3 border border-secondary text-secondary font-semibold rounded-lg hover:bg-secondary hover:text-white transition-all duration-300">
                        View Protocols
                        <span class="material-symbols-outlined text-sm transition-transform duration-300 group-hover:translate-x-1">arrow_forward</span>
                    </a>
                </div>
            </div>

            <div class="reveal-on-scroll delay-200 group relative bg-white border border-outline-variant/30 rounded-xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 flex flex-col h-full">
                <div class="h-48 overflow-hidden relative">
                    <img alt="Compliance Verification" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBILdGP4YritEoS6JE9OoVe7s2XMnmf-eXz3F65sjMRV2BaH2uIOXvpfsMsZy4s_YKQYsDNblwwp-Ej-xHz_bvg-CFlrY4V60etNA_Z7DMV5zlkkyhQifMvlHBLQ7YV3qGsaoVo87jcE9mUQCVZHmx6dOjiK0EjcUWCiWmt-LYMdDluiD4ho0BQACIR05z4XfJPa2CImt1i_AWIIvyVUXUs5Q8JJbMQTXPRAL9-1PiesOe4Os8FmDD3Wz1NQMo1VUFGLqabxRrAM-g"/>
                    <div class="absolute inset-0 bg-primary/10 group-hover:bg-transparent transition-colors duration-500"></div>
                </div>
                <div class="p-8 flex flex-col flex-grow">
                    <span class="material-symbols-outlined text-primary mb-4 text-[32px] transition-transform duration-300 group-hover:scale-110">verified_user</span>
                    <h3 class="text-xl font-bold text-primary mb-3">Compliance Verification</h3>
                    <p class="text-sm text-outline mb-8 flex-grow">Rigorous auditing of systems against ISO 17025 and national safety standards to ensure legal and operational adherence.</p>
                    <a href="{{ route('services') }}" class="flex items-center justify-between w-full px-5 py-3 border border-secondary text-secondary font-semibold rounded-lg hover:bg-secondary hover:text-white transition-all duration-300">
                        View Protocols
                        <span class="material-symbols-outlined text-sm transition-transform duration-300 group-hover:translate-x-1">arrow_forward</span>
                    </a>
                </div>
            </div>

            <div class="reveal-on-scroll group relative bg-white border border-outline-variant/30 rounded-xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 flex flex-col h-full">
                <div class="h-48 overflow-hidden relative">
                    <img alt="Industrial Equipment Testing" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDfqB2O1EIwshQusAzMxwxxJ-F6PbkP1KrjjCoe8WHOGS3JyhEb6Jbg5vBfFTintakxfQcCjDFruAtqYclWH7C1pumBSCLlQkbq7z_50fD4xzny4ONRQCJfuEM18y2vTs4M6N6-qGTvumtbnqqQZ3JmVRbjqZM8fl1tXaLWR2jRzzFqCNhWVa6DW1rh_fiIyX_abeam10tVMOkqjWBbCNa8irS2G58vyY36vSJgnj5k8B8c0tQL386JvjERB-UeqeYwGMGRUI_7rNg"/>
                    <div class="absolute inset-0 bg-primary/10 group-hover:bg-transparent transition-colors duration-500"></div>
                </div>
                <div class="p-8 flex flex-col flex-grow">
                    <span class="material-symbols-outlined text-primary mb-4 text-[32px] transition-transform duration-300 group-hover:scale-110">precision_manufacturing</span>
                    <h3 class="text-xl font-bold text-primary mb-3">Industrial Equipment</h3>
                    <p class="text-sm text-outline mb-8 flex-grow">Stress testing and efficiency analysis for heavy-duty motors, generators, and robotic production lines.</p>
                    <a href="{{ route('services') }}" class="flex items-center justify-between w-full px-5 py-3 border border-secondary text-secondary font-semibold rounded-lg hover:bg-secondary hover:text-white transition-all duration-300">
                        View Protocols
                        <span class="material-symbols-outlined text-sm transition-transform duration-300 group-hover:translate-x-1">arrow_forward</span>
                    </a>
                </div>
            </div>

            <div class="reveal-on-scroll delay-100 group relative bg-white border border-outline-variant/30 rounded-xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 flex flex-col h-full">
                <div class="h-48 overflow-hidden relative">
                    <img alt="Safety Inspection" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAPXJ-AEkcrMrMogYr7uduibRLv1B42Kc3VJJdkTbnxgjp5mxvq4BcbY7J9uhL7aQ-CiA3uAM8ZpshdzLqGDC72oL1y-99rlGoQ_0BPGKaj-hTBKHGK8zStbezF05SbKn7O4G4ALGgtWrWjyqz_NyR7IKOIjS2iJjBPREMeS-Le7EQCWiD1ld66JUKTXgnQNT6Mdc9FEK37j3uD4UWi_f78dBOLd20Bw_1DH7snMSHbW6z4tcaLHitytotnmUDJ5x03gRZ41fKsRRc"/>
                    <div class="absolute inset-0 bg-primary/10 group-hover:bg-transparent transition-colors duration-500"></div>
                </div>
                <div class="p-8 flex flex-col flex-grow">
                    <span class="material-symbols-outlined text-primary mb-4 text-[32px] transition-transform duration-300 group-hover:scale-110">security</span>
                    <h3 class="text-xl font-bold text-primary mb-3">Safety Inspection</h3>
                    <p class="text-sm text-outline mb-8 flex-grow">On-site visual and thermal imaging inspections to identify potential hazards before they become critical failures.</p>
                    <a href="{{ route('services') }}" class="flex items-center justify-between w-full px-5 py-3 border border-secondary text-secondary font-semibold rounded-lg hover:bg-secondary hover:text-white transition-all duration-300">
                        View Protocols
                        <span class="material-symbols-outlined text-sm transition-transform duration-300 group-hover:translate-x-1">arrow_forward</span>
                    </a>
                </div>
            </div>

            <div class="reveal-on-scroll delay-200 group relative bg-white border border-outline-variant/30 rounded-xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 flex flex-col h-full">
                <div class="h-48 overflow-hidden relative">
                    <img alt="Certification Issuance" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDU955200oT8StVfQn7WaSvc9kG1QDC5FP4wtTgzdkdakPplkMG5wQfwPk_BaoEgULphLjnhhBTH0fnlJTagIT9TkxmkE_rLSr8faLCu06_I8tX3emnVyjqQCUnSW3L4TvRpQf-SBdg4pDA0WU7YLkLlo1AnwlcoV_-PGwjqU1xvv8vkoVzClc1Si0ihRkgZlT_mjOp2kr-Tj6YSTEdaf1KUrVpkYIIML7bamMpyV6THtQqycc-hS_ox7jI1PgkkEayDTkMJ-w_GRM"/>
                    <div class="absolute inset-0 bg-primary/10 group-hover:bg-transparent transition-colors duration-500"></div>
                </div>
                <div class="p-8 flex flex-col flex-grow">
                    <span class="material-symbols-outlined text-primary mb-4 text-[32px] transition-transform duration-300 group-hover:scale-110">badge</span>
                    <h3 class="text-xl font-bold text-primary mb-3">Certification Issuance</h3>
                    <p class="text-sm text-outline mb-8 flex-grow">Instant, verified certificate generation upon successful completion of testing and compliance protocols.</p>
                    <a href="{{ route('verify') }}" class="flex items-center justify-between w-full px-5 py-3 border border-secondary text-secondary font-semibold rounded-lg hover:bg-secondary hover:text-white transition-all duration-300">
                        Verify Sample
                        <span class="material-symbols-outlined text-sm transition-transform duration-300 group-hover:translate-x-1">arrow_forward</span>
                    </a>
                </div>
            </div>

            <div class="reveal-on-scroll group md:col-span-3 relative bg-primary-container text-white border border-outline-variant/30 rounded-2xl overflow-hidden hover:shadow-2xl transition-all duration-500 flex flex-col md:flex-row items-stretch">
                <div class="md:w-1/2 p-12 flex flex-col justify-center bg-[#0d2a3a]">
                    <span class="font-label-sm text-sm text-secondary uppercase tracking-[0.2em] mb-6 block font-bold">The Future of Testing</span>
                    <h3 class="text-3xl font-bold text-white mb-6">Want to Secure Your Infrastructure?</h3>
                    <p class="text-white/80 mb-8 max-w-lg">Get access to our corporate-grade subscription plans to manage multiple electrical product compliance cycles simultaneously.</p>
                    <div class="flex gap-4">
                        <a href="{{ route('plan') }}" class="bg-secondary text-white font-bold px-8 py-4 rounded-lg hover:bg-secondary/90 shadow-md hover:shadow-lg transition-all duration-300 text-center active:scale-95">Explore Premium Plans</a>
                        <a href="{{ route('contact') }}" class="border border-white/30 px-8 py-4 rounded-lg hover:bg-white/10 transition-all duration-300 text-center">Contact Sales</a>
                    </div>
                </div>
                <div class="md:w-1/2 h-80 md:h-auto overflow-hidden relative bg-primary">
                    <img alt="Lab Automation" class="w-full h-full object-cover opacity-50 mix-blend-overlay transition-transform duration-700 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCWBuox1w9r0lM_ms7GF4N5eQOCgBwOFo2cLqxQ3W_8J66pwyWI4w_grZPHvZvDwMFeM8GGZhJ2bMZZ_C_oznBI-PHkghIDxRcwFnP6tCHDYb3t5d-HQZ_dE5Xd17oryw6WvjX5eDkJiSBwqqJikW_4Qwjlv4EHiwwGhobnO-J0qRbjpzAAwBvW1ourC4Hwm0jQmQ_qs15VrVStTmVcNcliF6RuO8-i89i1SNqQeKwnIBoEJIDl9qNqnNo_ugMqqQNmXeE5yeUUvo4"/>
                    <div class="absolute inset-0 bg-gradient-to-r from-[#0d2a3a] via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="px-6 md:px-12 py-16 border-t border-outline-variant/30 bg-white">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-12 max-w-7xl mx-auto">
            <div class="text-center md:text-left reveal-on-scroll">
                <div class="text-4xl md:text-5xl font-extrabold text-primary mb-2 tracking-tight transition-transform duration-300 hover:scale-105 inline-block">15k+</div>
                <div class="text-xs text-outline uppercase tracking-wider font-semibold">Devices Certified</div>
            </div>
            <div class="text-center md:text-left reveal-on-scroll delay-100">
                <div class="text-4xl md:text-5xl font-extrabold text-primary mb-2 tracking-tight transition-transform duration-300 hover:scale-105 inline-block">99.8%</div>
                <div class="text-xs text-outline uppercase tracking-wider font-semibold">Uptime Reliability</div>
            </div>
            <div class="text-center md:text-left reveal-on-scroll delay-200">
                <div class="text-4xl md:text-5xl font-extrabold text-primary mb-2 tracking-tight transition-transform duration-300 hover:scale-105 inline-block">ISO</div>
                <div class="text-xs text-outline uppercase tracking-wider font-semibold">17025 Accredited</div>
            </div>
            <div class="text-center md:text-left reveal-on-scroll delay-300">
                <div class="text-4xl md:text-5xl font-extrabold text-primary mb-2 tracking-tight transition-transform duration-300 hover:scale-105 inline-block">24/7</div>
                <div class="text-xs text-outline uppercase tracking-wider font-semibold">Active Monitoring</div>
            </div>
        </div>
    </section>
</main>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const observerOptions = {
            root: null, // Browser window default viewport rahega
            rootMargin: "0px",
            threshold: 0.15 // Jab element 15% screen par dikhega tab trigger hoga
        };

        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("is-visible");
                    observer.unobserve(entry.target); // Ek baar chalne ke baad dobara trigger nahi karega (Performance optimization)
                }
            });
        }, observerOptions);

        // Saare target elements par observer loop chalana
        const targets = document.querySelectorAll(".reveal-on-scroll");
        targets.forEach(target => observer.observe(target));
    });
</script>

@endsection