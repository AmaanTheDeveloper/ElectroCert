@extends('user.nav')
@section('user')

<main class="pt-32 pb-20 px-margin-mobile md:px-margin-desktop max-w-[1440px] mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-center mb-24">
        <div class="lg:col-span-7">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm mb-6">
                <span class="material-symbols-outlined text-[16px]">verified_user</span>
                ISO 17025 ACCREDITED VERIFICATION
            </div>
            <h1 class="font-display-lg text-display-lg text-primary mb-6 leading-tight">
                Verify Engineering <br/>
                <span class="text-secondary">Integrity</span> Instantly.
            </h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant max-w-xl mb-10">
                Access our secure industrial ledger to validate electrical certification authenticity. Ensure compliance with global safety standards through our real-time cryptographic verification engine.
            </p>
            
            <div class="glass-panel border border-outline-variant/50 p-6 rounded-xl shadow-sm max-w-2xl">
                <label class="block font-label-sm text-label-sm text-outline mb-2">CERTIFICATE SERIAL NUMBER</label>
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="relative flex-grow">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-outline">terminal</span>
                        <input class="w-full pl-12 pr-4 py-4 bg-transparent border-b-2 border-outline focus:border-primary focus:ring-0 font-label-sm transition-all outline-none" id="certId" placeholder="e.g. EC-2024-8842-XP" type="text"/>
                    </div>
                    <button class="bg-primary text-on-primary px-8 py-4 rounded-lg font-button text-button flex items-center justify-center gap-2 hover:bg-primary-container transition-all group shadow-md active:scale-95" id="verifyBtn" onclick="handleVerify()">
                        <span id="btnText">Verify Now</span>
                        <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform" id="btnIcon">arrow_forward</span>
                    </button>
                </div>
                <div class="mt-4 flex items-center gap-4">
                    <span class="flex items-center gap-1 text-[12px] font-label-sm text-on-surface-variant/60">
                        <span class="material-symbols-outlined text-[14px]">encrypted</span> 256-bit SSL
                    </span>
                    <span class="flex items-center gap-1 text-[12px] font-label-sm text-on-surface-variant/60">
                        <span class="material-symbols-outlined text-[14px]">database</span> Industrial Ledger
                    </span>
                </div>
            </div>
        </div>
        
        <div class="lg:col-span-5 relative hidden lg:block">
            <div class="absolute inset-0 bg-gradient-to-tr from-primary/10 to-secondary/10 rounded-3xl -rotate-3"></div>
            <div class="relative aspect-square rounded-3xl overflow-hidden shadow-2xl border border-white/20">
                <img alt="Industrial Control Panel" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCKR2j0XXIlPr6idYJCvyKSwxybVP7ZYOmnuaQtDhg7gMPU0BbL5tskYmgHcMfuAYH0LtVXlYtsmgbJfx2yTaKhnAy6tlAQoFsmGat2aR3uVxh1EspfZSPlu2yeFPZtPL8a7WX-Zvnt5BdUApKGOf3vwFv-a_OaSxVez-Xa43MfRPeMiH8SYzKcza8c9N123m7VtcIvYjZwWwck9oeBjMzinY41539DdVNxZIAgi7mTrKcYemjEsRFJ3sh9tw2QJ56M4sgyPgMkGe8"/>
            </div>
            <div class="absolute -bottom-8 -left-8 glass-panel p-6 rounded-2xl shadow-xl border border-outline-variant/30">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-secondary-container flex items-center justify-center">
                        <span class="material-symbols-outlined text-on-secondary-container">engineering</span>
                    </div>
                    <div>
                        <div class="font-label-sm text-label-sm text-outline">ACTIVE NODES</div>
                        <div class="font-headline-md text-headline-md text-primary">1,284 Global</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="hidden opacity-0 transform translate-y-8 transition-all duration-700" id="resultArea">
        </div>

    <div class="mt-32">
        <h3 class="font-headline-lg text-headline-lg text-center text-primary mb-16">Global Verification Standards</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter">
            <div class="p-8 border border-outline-variant rounded-2xl hover:bg-white hover:shadow-lg transition-all duration-300">
                <span class="material-symbols-outlined text-secondary text-4xl mb-4">security</span>
                <h4 class="font-headline-md text-headline-md text-primary mb-2">Cryptographic</h4>
                <p class="font-body-md text-on-surface-variant">Each certificate is signed with a unique 2048-bit RSA key for tamper-proof security.</p>
            </div>
            <div class="p-8 border border-outline-variant rounded-2xl hover:bg-white hover:shadow-lg transition-all duration-300">
                <span class="material-symbols-outlined text-secondary text-4xl mb-4">update</span>
                <h4 class="font-headline-md text-headline-md text-primary mb-2">Real-Time</h4>
                <p class="font-body-md text-on-surface-variant">Status is checked live against our central industrial ledger for revocation status.</p>
            </div>
            <div class="p-8 border border-outline-variant rounded-2xl hover:bg-white hover:shadow-lg transition-all duration-300">
                <span class="material-symbols-outlined text-secondary text-4xl mb-4">gavel</span>
                <h4 class="font-headline-md text-headline-md text-primary mb-2">Compliant</h4>
                <p class="font-body-md text-on-surface-variant">Full adherence to ISO, IEC, and local electrical safety regulations globally.</p>
            </div>
            <div class="p-8 border border-outline-variant rounded-2xl hover:bg-white hover:shadow-lg transition-all duration-300">
                <span class="material-symbols-outlined text-secondary text-4xl mb-4">account_balance</span>
                <h4 class="font-headline-md text-headline-md text-primary mb-2">Enterprise</h4>
                <p class="font-body-md text-on-surface-variant">Supports massive batch verification and API integration for industrial portals.</p>
            </div>
        </div>
    </div>
</main>

<script>
function handleVerify() {
    let certId = document.getElementById('certId').value;
    let resultArea = document.getElementById('resultArea');
    let btn = document.getElementById('verifyBtn');
    let btnText = document.getElementById('btnText');
    
    if(!certId.trim()) {
        alert('Please enter a certificate serial number first.');
        return;
    }

    // Trigger state change hooks
    btn.disabled = true;
    btnText.innerText = 'Checking...';

    fetch("{{ route('certificate.verify.status') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ certificate_number: certId })
    })
    .then(response => {
        if(!response.ok) { throw new Error('Not found'); }
        return response.json();
    })
    .then(data => {
        // Reset states
        btn.disabled = false;
        btnText.innerText = 'Verify Now';

        // Inject Success Architecture Template
        resultArea.innerHTML = `
            <div class="flex items-center gap-4 mb-8">
                <div class="h-px flex-grow bg-outline-variant"></div>
                <h2 class="font-headline-md text-headline-md text-primary">Validation Record</h2>
                <div class="h-px flex-grow bg-outline-variant"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                <div class="md:col-span-2 glass-panel border-2 border-green-500/30 rounded-2xl p-8 relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-8">
                        <div class="flex flex-col items-end">
                            <span class="material-symbols-outlined text-green-600 text-6xl" style="font-variation-settings: 'FILL' 1;">verified</span>
                            <span class="font-label-sm text-label-sm text-green-600 mt-2 font-bold">AUTHENTIC DOCUMENT</span>
                        </div>
                    </div>
                    <div class="flex flex-col gap-8">
                        <div>
                            <span class="font-label-sm text-label-sm text-outline">CERTIFICATE SERIAL</span>
                            <h3 class="font-headline-lg text-headline-lg text-primary font-mono">${data.details.number}</h3>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-8">
                            <div>
                                <p class="font-label-sm text-label-sm text-outline">LEDGER STATUS</p>
                                <div class="inline-flex items-center gap-1 text-green-600 font-semibold mt-1">
                                    <span class="w-2 h-2 rounded-full bg-green-600"></span>
                                    ${data.details.status}
                                </div>
                            </div>
                            <div>
                                <p class="font-label-sm text-label-sm text-outline">REGISTRATION DATE</p>
                                <p class="font-body-lg text-body-lg text-on-surface font-semibold">${data.details.date}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-surface-container-low p-6 rounded-2xl border border-outline-variant flex flex-col justify-between">
                    <div>
                        <h4 class="font-label-sm text-label-sm text-primary mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined text-secondary">security</span> BLOCKCHAIN SECURE
                        </h4>
                        <p class="text-sm text-on-surface-variant">This tracking layer confirms your hardware token matches the decentralized deployment registry records.</p>
                    </div>
                </div>
            </div>
        `;

        // Trigger animations mapping
        resultArea.classList.remove('hidden');
        setTimeout(() => {
            resultArea.classList.remove('opacity-0', 'translate-y-8');
        }, 50);
    })
    .catch(error => {
        btn.disabled = false;
        btnText.innerText = 'Verify Now';

        // Inject Failed Template Block
        resultArea.innerHTML = `
            <div class="flex items-center gap-4 mb-8">
                <div class="h-px flex-grow bg-outline-variant"></div>
                <h2 class="font-headline-md text-headline-md text-red-600">Verification Failure</h2>
                <div class="h-px flex-grow bg-outline-variant"></div>
            </div>
            <div class="glass-panel border-2 border-red-500/30 rounded-2xl p-8 text-center max-w-2xl mx-auto">
                <span class="material-symbols-outlined text-red-500 text-6xl mb-4">gavel</span>
                <h3 class="text-xl font-bold text-primary mb-2">Certificate Not Verified ❌</h3>
                <p class="text-on-surface-variant text-sm">The provided context parameter string does not correspond with any active records logged into our global safety index database. Please audit your entries and resubmit.</p>
            </div>
        `;

        resultArea.classList.remove('hidden');
        setTimeout(() => {
            resultArea.classList.remove('opacity-0', 'translate-y-8');
        }, 50);
    });
}
</script>

@endsection