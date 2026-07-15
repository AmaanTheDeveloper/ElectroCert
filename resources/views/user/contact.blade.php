@extends('user.nav')
@section('user')

<main class="pt-24 pb-12 px-4 md:px-8 max-w-7xl mx-auto font-sans">
    <header class="mb-12 max-w-2xl">
        <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight mb-4">
            Partner with Precision.
        </h1>
        <p class="text-lg text-slate-600 leading-relaxed">
            Our engineering labs operate at the intersection of rigorous safety standards and industrial innovation. Reach out for certification support, technical inquiries, or facility access.
        </p>
    </header>

    @if(session('success'))
        <div class="mb-8 p-4 bg-emerald-50 border border-emerald-400 text-emerald-800 rounded-xl flex items-center gap-3 shadow-sm transition-all animate-fade-in">
            <span class="material-symbols-outlined text-emerald-600">check_circle</span>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <div class="lg:col-span-7 bg-white/80 backdrop-blur-md rounded-2xl p-6 md:p-10 shadow-md border border-slate-200/80">
            <h2 class="text-2xl font-bold text-slate-900 mb-8 flex items-center gap-2">
                <span class="material-symbols-outlined text-slate-500">edit_note</span>
                Inquiry Form
            </h2>
            
            <form action="{{ route('inquiry.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-8">
                @csrf
                
                <div class="flex flex-col gap-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Full Name</label>
                    <input name="name" value="{{ old('name') }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl py-3 px-4 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-transparent transition-all" placeholder="Johnathan Miller" type="text" required/>
                    @error('name') <span class="text-rose-600 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                </div>
                
                <div class="flex flex-col gap-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Organization</label>
                    <input name="organization" value="{{ old('organization') }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl py-3 px-4 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-transparent transition-all" placeholder="Tesla Industrial" type="text"/>
                </div>
                
                <div class="flex flex-col gap-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Email Address</label>
                    <input name="email" value="{{ old('email') }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl py-3 px-4 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-transparent transition-all" placeholder="j.miller@enterprise.com" type="email" required/>
                    @error('email') <span class="text-rose-600 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                </div>
                
                <div class="flex flex-col gap-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Subject Area</label>
                    <div class="relative">
                        <select name="subject" class="w-full bg-slate-50 border border-slate-300 rounded-xl py-3 px-4 text-slate-800 appearance-none focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-transparent transition-all cursor-pointer">
                            <option value="ISO 17025 Compliance" {{ old('subject') == 'ISO 17025 Compliance' ? 'selected' : '' }}>ISO 17025 Compliance</option>
                            <option value="High Voltage Testing" {{ old('subject') == 'High Voltage Testing' ? 'selected' : '' }}>High Voltage Testing</option>
                            <option value="Circuit Integrity" {{ old('subject') == 'Circuit Integrity' ? 'selected' : '' }}>Circuit Integrity</option>
                            <option value="General Support" {{ old('subject') == 'General Support' ? 'selected' : '' }}>General Support</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                            <span class="material-symbols-outlined">expand_more</span>
                        </div>
                    </div>
                </div>
                
                <div class="flex flex-col gap-2 md:col-span-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Technical Brief</label>
                    <textarea name="message" class="w-full bg-slate-50 border border-slate-300 rounded-xl py-3 px-4 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-transparent transition-all resize-none" placeholder="Describe the testing requirements or certification needs..." rows="4" required>{{ old('message') }}</textarea>
                    @error('message') <span class="text-rose-600 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                </div>
                
                <div class="md:col-span-2 flex flex-col sm:flex-row justify-between items-center gap-4 pt-4 border-t border-slate-100">
                    <span class="text-xs text-slate-500 flex items-center gap-1.5 order-2 sm:order-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                        Est. response time: 2-4 business hours
                    </span>
                    <button class="w-full sm:w-auto bg-slate-950 text-white font-semibold uppercase tracking-wider text-sm px-8 py-4 rounded-xl shadow-md hover:bg-slate-800 active:scale-[0.98] transition-all flex justify-center items-center gap-2 order-1 sm:order-2 group" type="submit">
                        Transmit Message
                        <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform" style="font-variation-settings: 'FILL' 0;">send</span>
                    </button>
                </div>
            </form>
        </div>

        <div class="lg:col-span-5 flex flex-col gap-6">
            <div class="bg-slate-950 text-white p-6 md:p-8 rounded-2xl shadow-lg border border-slate-800">
                <div class="flex flex-col gap-6">
                    <div class="flex items-start gap-4">
                        <div class="p-2 bg-slate-800 rounded-lg text-amber-400">
                            <span class="material-symbols-outlined block" style="font-variation-settings: 'FILL' 1;">location_on</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-1">Industrial Headquarters</h3>
                            <p class="text-slate-200 text-sm leading-relaxed">8800 Circuitry Way, Sector 7G<br/>Power Grid Complex, CA 94043</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="p-2 bg-slate-800 rounded-lg text-amber-400">
                            <span class="material-symbols-outlined block" style="font-variation-settings: 'FILL' 1;">call</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-1">24/7 Lab Technical Line</h3>
                            <p class="text-slate-200 text-sm font-semibold">+1 (800) ELECTRO-CERT</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="p-2 bg-slate-800 rounded-lg text-amber-400">
                            <span class="material-symbols-outlined block" style="font-variation-settings: 'FILL' 1;">mail</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-1">General Correspondence</h3>
                            <p class="text-slate-200 text-sm">engineering@electrocert.com</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-md border border-slate-200/80">
                <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-slate-500">schedule</span>
                    Lab Operations
                </h3>
                <div class="space-y-3.5">
                    <div class="flex justify-between border-b border-slate-100 pb-2.5 text-sm">
                        <span class="text-slate-600 font-medium">Monday – Friday</span>
                        <span class="font-semibold text-slate-900">08:00 – 9:00 PKT</span>
                    </div>
                    <div class="flex justify-between border-b border-slate-100 pb-2.5 text-sm">
                        <span class="text-slate-600 font-medium">Saturday</span>
                        <span class="font-semibold text-slate-900">08:00 – 16:00 PKT</span>
                    </div>
                    <div class="flex justify-between text-sm pt-0.5">
                        <span class="text-slate-600 font-medium">Sunday</span>
                        <span class="font-bold text-rose-600 bg-rose-50 px-2 py-0.5 rounded">Emergency Only</span>
                    </div>
                </div>
            </div>

            <div class="relative h-64 w-full rounded-2xl overflow-hidden shadow-md group border border-slate-200">
                <iframe class="w-full h-full grayscale brightness-75 group-hover:scale-105 transition-transform duration-700" 
                    src="https://maps.google.com/maps?q=Silicon%20Valley&t=&z=13&ie=UTF-8&iwloc=&output=embed" 
                    frameborder="0" scrolling="no" marginheight="0" marginwidth="0">
                </iframe>
                <div class="absolute inset-0 bg-slate-900/10 pointer-events-none"></div>
                <div class="absolute bottom-4 left-4 right-4 bg-white/95 backdrop-blur-md p-3 rounded-xl shadow-sm flex justify-between items-center border border-slate-100">
                    <span class="text-xs font-semibold text-slate-900 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Live Lab Status: Operational
                    </span>
                    <a class="text-slate-900 font-bold text-xs underline underline-offset-4 hover:text-slate-700" href="https://maps.google.com/?q=Silicon+Valley" target="_blank">Get Directions</a>
                </div>
            </div>
            
        </div>
    </div>
</main>

@endsection