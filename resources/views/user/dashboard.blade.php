@extends('user.sidebar')

@section('userContent')

@if(request()->has('q'))
    <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
        <h4 class="text-sm font-bold text-blue-800">Search Results for: {{ request('q') }}</h4>
        <a href="{{ route('user.dashboard') }}" class="text-xs text-blue-600 underline">Clear Search</a>
    </div>
@endif



<div class="w-full bg-white border-b border-slate-200 px-4 sm:px-6 py-3 flex items-center justify-between sticky top-0 z-40" style="font-family: 'Inter', sans-serif;">
    <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-[#003441] font-bold">electric_bolt</span>
        <span class="font-extrabold text-lg text-[#003441] tracking-tight">ElectroCert</span>
    </div>
    
    <div class="flex items-center gap-4 sm:gap-6">
        <a href="{{ route('home') }}" class="text-sm font-semibold text-slate-600 hover:text-[#003441] flex items-center gap-1 transition-colors">
            <span class="material-symbols-outlined text-lg">home</span> <span class="hidden sm:inline">Main Web</span>
        </a>
        <a href="{{ route('services') }}" class="text-sm font-semibold text-slate-600 hover:text-[#003441] flex items-center gap-1 transition-colors">
            <span class="material-symbols-outlined text-lg">build</span> <span class="hidden sm:inline">Services</span>
        </a>
        <a href="{{ route('contact') }}" class="text-sm font-semibold text-slate-600 hover:text-[#003441] flex items-center gap-1 transition-colors">
            <span class="material-symbols-outlined text-lg">mail</span> <span class="hidden sm:inline">Contact</span>
        </a>
    </div>
</div>

<div class="p-3 sm:p-6 max-w-[1400px] mx-auto w-full relative flex-1">
    
    {{-- Success Alert --}}
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-xl shadow-sm" role="alert">
            <p class="font-bold">{{ session('success') }}</p>
        </div>
    @endif

    {{-- plan lock blur effect --}}
    <div class="w-full @if(!$isPlanValid) select-none pointer-events-none filter blur-[5px] opacity-30 @endif">
        
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-bold text-on-surface">Dashboard Overview</h2>
                <p class="text-sm text-on-surface-variant">Real-time monitoring of electrical compliance and certification lifecycles.</p>
            </div>
            @if($isPlanValid)
                <a href="{{ route('products.create') }}" class="w-full sm:w-auto bg-[#003d9b] text-white px-4 py-2 rounded-lg flex items-center justify-center gap-2 hover:opacity-90 transition-opacity font-semibold shadow">
                    <span class="material-symbols-outlined">add</span> New Product Submission                
                </a>
            @else
                <button disabled class="w-full sm:w-auto bg-slate-300 text-slate-500 px-4 py-2 rounded-lg flex items-center justify-center gap-2 font-semibold cursor-not-allowed shadow">
                    <span class="material-symbols-outlined">lock</span> Action Locked
                </button>
            @endif
        </div>  

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8" style="font-family: 'Inter', system-ui, -apple-system, sans-serif;">
            
            <div class="bg-white border border-slate-200 p-4 rounded-xl shadow-sm transition-all" style="display: flex; flex-direction: column; justify-content: space-between; background: #ffffff; border: 1px solid #e2e8f0; border-bottom: 3px solid #64748b;">
                <div class="flex items-center justify-between mb-2" style="display: flex; align-items: center; justify-content: space-between;">
                    <svg style="width: 20px; height: 20px; color: #475569;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://w3.org">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <span class="text-xs text-slate-500" style="font-size: 11px; font-weight: 700; color: #64748b;">+{{ $thisMonthProducts ?? 0 }} this month</span>
                </div>
                <div style="margin-top: 12px; text-align: left;">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider" style="font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin: 0;">Total Products</p>
                    <p class="text-3xl font-bold text-slate-900" style="font-size: 28px; font-weight: 700; color: #0284c7; margin: 4px 0 0 0;">{{ $totalProducts ?? 0 }}</p>
                </div>
            </div>

            <div class="bg-white border border-slate-200 p-4 rounded-xl shadow-sm transition-all" style="display: flex; flex-direction: column; justify-content: space-between; background: #ffffff; border: 1px solid #e2e8f0; border-bottom: 3px solid #0284c7;">
                <div class="flex items-center justify-between mb-2" style="display: flex; align-items: center; justify-content: space-between;">
                    <svg style="width: 20px; height: 20px; color: #0284c7;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://w3.org">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 21a3 3 0 00-3-3H7.5a3 3 0 00-3 3M12 3v11.25M9.75 6h4.5M6.25 15h11.5"></path>
                    </svg>
                    <span class="text-xs font-semibold text-sky-600" style="font-size: 11px; font-weight: 700; color: #0284c7;">{{ $priorityTests ?? 0 }} Priority</span>
                </div>
                <div style="margin-top: 12px; text-align: left;">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider" style="font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin: 0;">Active Tests</p>
                    <p class="text-3xl font-bold text-slate-900" style="font-size: 28px; font-weight: 700; color: #0f172a; margin: 4px 0 0 0;">{{ $activeTests ?? 0 }}</p>
                </div>
            </div>

            <div class="bg-white border border-slate-200 p-4 rounded-xl shadow-sm transition-all" style="display: flex; flex-direction: column; justify-content: space-between; background: #ffffff; border: 1px solid #e2e8f0; border-bottom: 3px solid #10b981;">
                <div class="flex items-center justify-between mb-2" style="display: flex; align-items: center; justify-content: space-between;">
                    <svg style="width: 20px; height: 20px; color: #10b981;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://w3.org">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-xs font-semibold text-emerald-600" style="font-size: 11px; font-weight: 700; color: #10b981;">{{ $successRate ?? 0 }}% Success</span>
                </div>
                <div style="margin-top: 12px; text-align: left;">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider" style="font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin: 0;">Approved</p>
                    <p class="text-3xl font-bold text-emerald-600" style="font-size: 28px; font-weight: 700; color: #10b981; margin: 4px 0 0 0;">{{ $approvedCount ?? 0 }}</p>
                </div>
            </div>

            <div class="bg-white border border-slate-200 p-4 rounded-xl shadow-sm transition-all" style="display: flex; flex-direction: column; justify-content: space-between; background: #ffffff; border: 1px solid #e2e8f0; border-bottom: 3px solid #f59e0b;">
                <div class="flex items-center justify-between mb-2" style="display: flex; align-items: center; justify-content: space-between;">
                    <svg style="width: 20px; height: 20px; color: #f59e0b;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://w3.org">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.25 2.25 0 0113.5 2.25H15a2.25 2.25 0 012.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V18.25A2.25 2.25 0 0010.5 20.5h1.5"></path>
                    </svg>
                    <span class="text-xs font-semibold text-amber-600" style="font-size: 11px; font-weight: 700; color: #d97706;">{{ isset($dueToday) && $dueToday > 0 ? 'Due Today' : 'Pending' }}</span>
                </div>
                <div style="margin-top: 12px; text-align: left;">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider" style="font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin: 0;">Pending Reviews</p>
                    <p class="text-3xl font-bold text-amber-500" style="font-size: 28px; font-weight: 700; color: #d97706; margin: 4px 0 0 0;">{{ $pendingReviews ?? 0 }}</p>
                </div>
            </div>

            <div class="bg-white border border-slate-200 p-4 rounded-xl shadow-sm transition-all" style="display: flex; flex-direction: column; justify-content: space-between; background: #ffffff; border: 1px solid #e2e8f0; border-bottom: 3px solid #ef4444;">
                <div class="flex items-center justify-between mb-2" style="display: flex; align-items: center; justify-content: space-between;">
                    <svg style="width: 20px; height: 20px; color: #ef4444;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://w3.org">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"></path>
                    </svg>
                    <span class="text-xs font-semibold text-red-600" style="font-size: 11px; font-weight: 700; color: #dc2626;">{{ isset($expiredCount) && $expiredCount > 0 ? 'Critical' : 'Safe' }}</span>
                </div>
                <div style="margin-top: 12px; text-align: left;">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider" style="font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin: 0;">Expired</p>
                    <p class="text-3xl font-bold text-red-600" style="font-size: 28px; font-weight: 700; color: #dc2626; margin: 4px 0 0 0;">{{ $expiredCount ?? 0 }}</p>
                </div>
            </div>

            <div class="bg-gradient-to-br from-[#0284c7] to-[#0369a1] text-white p-4 rounded-xl shadow-md border border-sky-600 relative overflow-hidden" style="display: flex; flex-direction: column; justify-content: space-between; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; box-shadow: 0 4px 12px rgba(2, 132, 199, 0.15);">
                <div class="flex items-center justify-between mb-2" style="display: flex; align-items: center; justify-content: space-between;">
                    <svg style="width: 20px; height: 20px; color: #ffffff;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://w3.org">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499c.173-.44.83-.44 1.002 0l2.12 5.106 5.56.48c.475.04.665.623.315.936l-4.14 3.714 1.13 5.48c.097.472-.41.839-.817.577l-4.71-3.078-4.71 3.078c-.407.262-.914-.105-.818-.577l1.13-5.48-4.14-3.714c-.35-.313-.16-.897.315-.936l5.56-.48 2.12-5.106z"></path>
                    </svg>
                </div>
                <div style="margin-top: 12px; text-align: left;">
                    <p class="text-xs uppercase tracking-wider opacity-75" style="font-size: 11px; font-weight: 600; color: rgba(255,255,255,0.8); text-transform: uppercase; letter-spacing: 0.05em; margin: 0;">Subscription</p>
                    <p class="text-xl font-bold" style="font-size: 18px; font-weight: 700; color: #ffffff; margin: 4px 0 0 0;">{{ $planName ?? 'Active Plan' }}</p>
                    <p class="text-[11px] mt-2 opacity-90 whitespace-nowrap" style="font-size: 10px; color: rgba(255,255,255,0.75); margin: 6px 0 0 0;">
                        Expires: {{ $expiryDate ?? 'N/A' }}
                    </p>
                </div>
            </div>
            
        </div>

       <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm" style="font-family: 'Inter', system-ui, -apple-system, sans-serif; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.02);">
    <style>
        @keyframes electroTrackFlow { 0% { stroke-dashoffset: 24; } 100% { stroke-dashoffset: 0; } }
        .flow-line-base { stroke: #e2e8f0; stroke-width: 4; stroke-linecap: round; }
        .flow-line-pulse { stroke-width: 4; stroke-linecap: round; stroke-dasharray: 6, 8; animation: electroTrackFlow 0.8s linear infinite; }
    </style>
    
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between" style="padding: 16px 24px; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between;">
        <h3 class="text-lg font-bold" style="color: #0f172a; font-weight: 700; font-size: 16px; margin: 0; letter-spacing: -0.01em;">Product Testing Progress</h3>
        <span class="px-3 py-1 bg-sky-50 text-sky-700 rounded-full text-xs font-semibold" style="background: #e0f2fe; color: #0369a1; padding: 4px 10px; border-radius: 9999px; font-size: 11px; font-weight: 700;">Pipeline Live</span>
    </div>

    <div class="p-4 sm:p-6" style="padding: 24px;">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 mb-6" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <div style="text-align: left;">
                <h4 class="font-bold text-base" style="color: #0f172a; font-weight: 700; font-size: 16px; margin: 0;">Smart Meter Operations Suite</h4>
                <p class="text-xs text-slate-400" style="font-size: 12px; color: #64748b; margin: 4px 0 0 0;">System Tracker Cluster: Lab Terminal Node-04</p>
            </div>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; color: #334155;">
                Testing Phase
            </div>
        </div>

        <div style="background: #f8fafc; border: 1px solid #f1f5f9; padding: 28px 20px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; gap: 8px; overflow-x: auto;">
            
            <div style="text-align: center; width: 100px; flex-shrink: 0; z-index: 10;">
                <div style="width: 42px; height: 42px; background: #f59e0b; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px auto; font-weight: 700; font-size: 14px; box-shadow: 0 4px 10px rgba(245,158,11,0.25);">
                    {{ $pipeline['intake'] ?? 0 }}
                </div>
                <span style="font-size: 12px; font-weight: 600; color: #1e293b; display: block;">Submitted</span>
            </div>

            <div style="flex: 1; min-width: 30px; height: 16px; margin-bottom: 26px; display: flex; align-items: center;">
                <svg style="width: 100%; height: 100%;" preserveAspectRatio="none" viewBox="0 0 100 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <line x1="0" y1="8" x2="100" y2="8" class="flow-line-base" />
                    <line x1="0" y1="8" x2="100" y2="8" class="flow-line-pulse" stroke="#f59e0b" />
                </svg>
            </div>

            <div style="text-align: center; width: 100px; flex-shrink: 0; z-index: 10;">
                <div style="width: 42px; height: 42px; background: #0284c7; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px auto; font-weight: 700; font-size: 14px; box-shadow: 0 4px 10px rgba(2,132,199,0.25);">
                    {{ $pipeline['lab_testing'] ?? 0 }}
                </div>
                <span style="font-size: 12px; font-weight: 600; color: #1e293b; display: block;">Testing</span>
            </div>

            <div style="flex: 1; min-width: 30px; height: 16px; margin-bottom: 26px; display: flex; align-items: center;">
                <svg style="width: 100%; height: 100%;" preserveAspectRatio="none" viewBox="0 0 100 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <line x1="0" y1="8" x2="100" y2="8" class="flow-line-base" />
                    <line x1="0" y1="8" x2="100" y2="8" class="flow-line-pulse" stroke="#0284c7" />
                </svg>
            </div>

            <div style="text-align: center; width: 100px; flex-shrink: 0; z-index: 10;">
                <div style="width: 42px; height: 42px; background: #a855f7; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px auto; font-weight: 700; font-size: 14px; box-shadow: 0 4px 10px rgba(168,85,247,0.25);">
                    {{ $pipeline['qa_review'] ?? 0 }}
                </div>
                <span style="font-size: 12px; font-weight: 600; color: #1e293b; display: block;">Review</span>
            </div>

            <div style="flex: 1; min-width: 30px; height: 16px; margin-bottom: 26px; display: flex; align-items: center;">
                <svg style="width: 100%; height: 100%;" preserveAspectRatio="none" viewBox="0 0 100 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <line x1="0" y1="8" x2="100" y2="8" class="flow-line-base" />
                    <line x1="0" y1="8" x2="100" y2="8" class="flow-line-pulse" stroke="#a855f7" />
                </svg>
            </div>

            <div style="text-align: center; width: 100px; flex-shrink: 0; z-index: 10;">
                <div style="width: 42px; height: 42px; background: #10b981; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px auto; font-weight: 700; font-size: 14px; box-shadow: 0 4px 10px rgba(16,185,129,0.25);">
                    {{ $pipeline['approved'] ?? 0 }}
                </div>
                <span style="font-size: 12px; font-weight: 700; color: #10b981; display: block;">Report</span>
            </div>

        </div>
    </div>
</div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6" style="margin-top: 24px; font-family: 'Inter', system-ui, -apple-system, sans-serif;">
            
            <div class="md:col-span-2 flex flex-col gap-6">
                <div class="bg-white border border-slate-200 p-6 rounded-xl shadow-sm" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.02); text-align: left;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                        <h3 class="text-base font-bold" style="color: #0f172a; font-weight: 700; font-size: 15px; margin: 0;">Lab Resource Allotment</h3>
                        <span style="font-size: 11px; font-weight: 700; color: #16a34a; background: #f0fdf4; padding: 2px 8px; border-radius: 4px;">Optimized</span>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <div>
                            <div style="display: flex; justify-content: space-between; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px;">
                                <span>Thermal Stress Analyzer</span>
                                <span style="color: #0284c7;">85% Load</span>
                            </div>
                            <div style="width: 100%; height: 6px; background: #f1f5f9; border-radius: 10px; overflow: hidden;">
                                <div style="width: 85%; height: 100%; background: linear-gradient(90deg, #38bdf8, #0284c7); border-radius: 10px;"></div>
                            </div>
                        </div>
                        <div>
                            <div style="display: flex; justify-content: space-between; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px;">
                                <span>RF Compliance Chamber</span>
                                <span style="color: #a855f7;">60% Load</span>
                            </div>
                            <div style="width: 100%; height: 6px; background: #f1f5f9; border-radius: 10px; overflow: hidden;">
                                <div style="width: 60%; height: 100%; background: linear-gradient(90deg, #c084fc, #a855f7); border-radius: 10px;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 p-6 rounded-xl shadow-sm flex flex-col justify-between" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.02); text-align: left;">
                    <h3 class="text-base font-bold mb-2" style="color: #0f172a; font-weight: 700; font-size: 15px; margin: 0 0 12px 0;">Infrastructure Health</h3>
                    <div class="flex items-center gap-6" style="display: flex; align-items: center; gap: 24px;">
                        <div style="position: relative; display: flex; align-items: center; justify-content: center; width: 72px; height: 72px; shrink: 0;">
                            <svg style="width: 100%; height: 100%; transform: rotate(-90deg);" viewBox="0 0 36 36">
                                <circle cx="18" cy="18" r="16" fill="none" stroke="#f1f5f9" stroke-width="3.5"></circle>
                                <circle cx="18" cy="18" r="16" fill="none" stroke="#0284c7" stroke-width="3.5" stroke-dasharray="98 100" stroke-linecap="round"></circle>
                            </svg>
                            <span style="position: absolute; font-size: 14px; font-weight: 700; color: #0f172a;">98%</span>
                        </div>
                        <div class="space-y-2 text-xs" style="text-align: left;">
                            <div class="flex items-center gap-2" style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                                <div style="width: 8px; height: 8px; background: #0284c7; border-radius: 50%;"></div>
                                <span style="font-weight: 600; color: #334155; font-size: 12px;">Lab Cluster Availability</span>
                            </div>
                            <p style="margin: 0; color: #64748b; font-size: 11px; line-height: 1.4;">All distributed calibration networks operating within normal thresholds.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="md:col-span-1" style="font-family: 'Inter', system-ui, -apple-system, sans-serif;">
                <div class="bg-white border border-slate-200 rounded-xl shadow-sm flex flex-col h-full" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.02); display: flex; flex-direction: column; height: 100%;">
                    <div class="px-6 py-4 border-b border-slate-100" style="padding: 16px 24px; border-bottom: 1px solid #f1f5f9;">
                        <h3 class="text-lg font-bold" style="color: #0f172a; font-weight: 700; font-size: 16px; margin: 0;">Recent Activity</h3>
                    </div>
                    <div class="p-6 space-y-4 flex-1" style="padding: 24px; display: flex; flex-direction: column; gap: 16px; flex: 1;">
                        @forelse(($myCertificates ?? collect())->take(4) as $activity)
                            <div class="flex gap-3 text-sm" style="display: flex; gap: 12px; align-items: flex-start; padding-bottom: 12px; border-bottom: 1px solid #f8fafc;">
                                @if(($activity->status ?? '') == 'issued')
                                    <span style="background: #f0fdf4; color: #16a34a; padding: 6px; border-radius: 8px; display: flex; shrink: 0;">
                                        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://w3.org">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </span>
                                @else
                                    <span style="background: #fffbeb; color: #d97706; padding: 6px; border-radius: 8px; display: flex; shrink: 0;">
                                        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://w3.org">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </span>
                                @endif
                                <div style="text-align: left;">
                                    <p style="margin: 0; color: #1e293b; font-size: 13px; font-weight: 500; line-height: 1.4;">
                                        <strong>Certificate {{ ucfirst($activity->status ?? 'Updated') }}</strong> for {{ Str::limit($activity->title ?? 'Device Model', 24) }}
                                    </p>
                                    <p class="text-xs text-slate-400" style="margin: 2px 0 0 0; font-size: 11px; color: #94a3b8;">
                                        {{ $activity->updated_at ? $activity->updated_at->diffForHumans() : 'Just now' }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <div style="padding: 40px 10px; text-align: center; color: #94a3b8; font-size: 13px; display: flex; flex-direction: column; align-items: center; justify-content: center; flex: 1;">
                                <svg style="width: 28px; height: 28px; opacity: 0.5; margin-bottom: 8px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://w3.org">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.25 2.25 0 0113.5 2.25H15a2.25 2.25 0 012.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V18.25A2.25 2.25 0 0010.5 20.5h1.5"></path>
                                </svg>
                                <span>No operations activity logged.</span>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>

    </div>

    {{-- Subscriptions active modal over lay check --}}
    @if(!$isPlanValid)
        <div class="absolute inset-0 flex items-center justify-center z-30 px-4 bg-slate-900/5 backdrop-blur-[2px] rounded-2xl">
            <div class="bg-white border border-slate-200 p-8 sm:p-12 rounded-2xl shadow-2xl max-w-md w-full text-center transform scale-100 transition-all">
                <div class="w-16 h-16 rounded-full bg-red-50 text-red-600 flex items-center justify-center mb-6 mx-auto shadow-inner">
                    <span class="material-symbols-outlined text-3xl font-bold">lock</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-on-surface mb-3 tracking-tight">Dashboard Access Locked!</h2>
                <p class="text-sm text-on-surface-variant leading-relaxed mb-8">
                    Your professional compliance engine dashboard is locked. Please choose a subscription package to activate your engineering tools and generate compliance certificates.
                </p>
                <div class="flex flex-col gap-3">
                    <a href="{{ route('plan') }}" class="block w-full bg-[#003441] text-white font-semibold px-6 py-3 rounded-xl shadow-lg hover:opacity-90 transition-all duration-150 text-sm">
                        Browse Subscription Plans & Unlock 🚀
                    </a>
                    <a href="{{ route('home') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800 transition-colors py-2">
                        ← Back to Public Website
                    </a>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection