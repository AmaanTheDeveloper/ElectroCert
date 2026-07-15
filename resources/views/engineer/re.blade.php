<x-engineer-layout>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap');

        .ar-verdict {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 16px;
            border-radius: 10px;
            border: 2px double;
            cursor: pointer;
            font-family: 'IBM Plex Mono', monospace;
            font-size: 12.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            transition: all 0.15s ease;
            user-select: none;
        }
        .ar-verdict-pass { color: #2F7A5C; border-color: #cfe4d8; background: #F7FBF8; }
        .ar-verdict-fail { color: #A63333; border-color: #f0d9d3; background: #FBF7F6; }
        
        /* Fixed Selection Tracking Rules using focus-within fallback for older browsers */
        .ar-verdict-pass:has(input:checked), .ar-verdict-pass:focus-within { border-color: #2F7A5C; background: rgba(47,122,92,0.08); box-shadow: 0 0 0 3px rgba(47,122,92,0.12); }
        .ar-verdict-fail:has(input:checked), .ar-verdict-fail:focus-within { border-color: #A63333; background: rgba(166,51,51,0.08); box-shadow: 0 0 0 3px rgba(166,51,51,0.12); }
        
        .ar-verdict-radio { width: 15px; height: 15px; accent-color: currentColor; flex-shrink: 0; }
        .ar-verdict-icon { font-size: 13px; line-height: 1; }
    </style>

    <x-slot name="header">
        <div style="font-family: 'IBM Plex Sans', sans-serif; text-align: left;">
            <p style="font-family: 'IBM Plex Mono', monospace; font-size: 11px; font-weight: 700; color: #0C6E69; text-transform: uppercase; letter-spacing: 0.18em; margin: 0 0 6px 0;">
                Engineering Submission
            </p>
            <h2 style="font-family: 'Space Grotesk', sans-serif; color: #12203B; font-weight: 700; font-size: 21px; margin: 0; letter-spacing: -0.01em;">
                {{ $testRequest->report ? 'Update Evaluation Report' : 'Compile Evaluation Report' }}
            </h2>
            <p style="color: #5B6472; font-size: 13px; margin-top: 6px; margin-bottom: 0;">
                Input technical test logs securely for 
                <span style="font-family: 'IBM Plex Mono', monospace; font-weight: 600; color: #12203B; background: #F7F5F0; border: 1px solid #DCD6C8; padding: 1px 7px; border-radius: 4px;">#{{ sprintf('%04d', $testRequest->id) }}</span>
            </p>
        </div>
    </x-slot>

    <div class="py-10" style="font-family: 'IBM Plex Sans', sans-serif; background-color: #FBFAF7; min-height: 100vh;">
        <div class="max-w-2xl mx-auto px-4">

            <!-- Validation Error Alert Logs -->
            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Admin Remarks Disclaimer Window (Visible during revision mode) -->
            @if($testRequest->report && ($testRequest->report->status == 'revision_required' || $testRequest->report->status == 'rejected'))
                <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50/70 p-4 text-sm text-amber-900">
                    <div class="flex gap-2.5 items-start">
                        <span class="mt-0.5 text-amber-600 font-bold font-mono">⚠ REVISION CONTEXT LOG:</span>
                        <div class="flex-1">
                            <p class="font-semibold text-slate-900">Admin Remarks for Correction:</p>
                            <p class="mt-1 text-xs text-slate-700 leading-relaxed bg-white/60 rounded-md p-2 border border-amber-100 font-mono">
                                {{ $testRequest->report->admin_remarks ?? $testRequest->report->feedback ?? 'No remarks given.' }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- High Integrity Form Card Box -->
            <div style="background: #ffffff; border: 1px solid #DCD6C8; border-radius: 16px; padding: 30px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 10px 24px rgba(15, 23, 42, 0.04); border-top: 4px solid #0C6E69;">
                <form action="{{ route('engineer.store', $testRequest->id) }}" method="POST" style="margin: 0; padding: 0;">
                    @csrf

                    <!-- Target Context Item Banner -->
                    <div style="background: #F7F5F0; background-image: repeating-linear-gradient(to bottom, rgba(18,32,59,0.035) 0px, rgba(18,32,59,0.035) 1px, transparent 1px, transparent 24px); border: 1px solid #DCD6C8; padding: 14px 18px; border-radius: 10px; margin-bottom: 22px; text-align: left;">
                        <span style="font-family: 'IBM Plex Mono', monospace; font-size: 11px; font-weight: 700; color: #0C6E69; text-transform: uppercase; letter-spacing: 0.12em; display: block;">Evaluating Material Node</span>
                        <span style="font-family: 'Space Grotesk', sans-serif; font-size: 15px; font-weight: 700; color: #12203B; display: block; margin-top: 5px;">
                            {{ $testRequest->test_name_or_product ?? 'Industrial Equipment Node' }}
                        </span>
                    </div>

                    <!-- Input 1: Summary Title -->
                    <div style="margin-bottom: 18px; text-align: left;">
                        <label style="display: block; font-family: 'IBM Plex Mono', monospace; font-size: 11px; font-weight: 600; color: #5B6472; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 7px;">Evaluation Summary</label>
                        <input type="text" name="summary_title" 
                               value="{{ old('summary_title', $testRequest->report?->summary_title) }}" 
                               placeholder="e.g., Capacitor Initial Capacitance and leakage profile parameters" required
                               style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #DCD6C8; border-radius: 8px; font-family: 'IBM Plex Sans', sans-serif; font-size: 13px; font-weight: 500; color: #12203B; outline: none; transition: border-color 0.15s, box-shadow 0.15s;"
                               onfocus="this.style.borderColor='#0C6E69'; this.style.boxShadow='0 0 0 3px rgba(12,110,105,0.10)';" onblur="this.style.borderColor='#DCD6C8'; this.style.boxShadow='none';" />
                    </div>

                    <!-- Input 2: Observations -->
                    <div style="margin-bottom: 22px; text-align: left;">
                        <label style="display: block; font-family: 'IBM Plex Mono', monospace; font-size: 11px; font-weight: 600; color: #5B6472; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 7px;">Detailed Technical Observations</label>
                        <textarea name="observations" rows="5" placeholder="Enter ambient results, physical damage logs or wireless connectivity metrics clearly..." required
                                  style="width: 100%; box-sizing: border-box; padding: 12px 14px; border: 1px solid #DCD6C8; border-radius: 8px; font-family: 'IBM Plex Sans', sans-serif; font-size: 13px; font-weight: 500; color: #12203B; outline: none; resize: vertical; transition: border-color 0.15s, box-shadow 0.15s;"
                                  onfocus="this.style.borderColor='#0C6E69'; this.style.boxShadow='0 0 0 3px rgba(12,110,105,0.10)';" onblur="this.style.borderColor='#DCD6C8'; this.style.boxShadow='none';">{{ old('observations', $testRequest->report?->observations) }}</textarea>
                    </div>

                    <!-- Input 3: Result Status Options Selection Grid -->
                    <div style="margin-bottom: 28px; text-align: left;">
                        <label style="display: block; font-family: 'IBM Plex Mono', monospace; font-size: 11px; font-weight: 600; color: #5B6472; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 9px;">Compliance Threshold Outcome</label>
                        <div style="display: flex; gap: 14px; align-items: center; width: 100%;">

                            @php($currentStatus = old('result_status', $testRequest->report?->result_status ?? 'pass'))

                            <!-- Pass Component Target -->
                            <label class="ar-verdict ar-verdict-pass">
                                <input type="radio" name="result_status" value="pass" 
                                       {{ $currentStatus == 'pass' ? 'checked' : '' }} class="ar-verdict-radio" />
                                <span class="ar-verdict-icon">&#10003;</span>
                                <span>Compliance Pass</span>
                            </label>

                            <!-- Fail Component Target -->
                            <label class="ar-verdict ar-verdict-fail">
                                <input type="radio" name="result_status" value="fail" 
                                       {{ $currentStatus == 'fail' ? 'checked' : '' }} class="ar-verdict-radio" />
                                <span class="ar-verdict-icon">&#10005;</span>
                                <span>Compliance Fail</span>
                            </label>

                        </div>
                    </div>

                    <!-- Form Action Triggers Bar -->
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; border-top: 1px solid #F1F0EA; padding-top: 20px; width: 100%;">
                        
                        <a href="{{ route('engineer.dashboard') }}" style="text-decoration: none; font-family: 'IBM Plex Mono', monospace; font-size: 12px; font-weight: 600; color: #5B6472; transition: color 0.15s;" onmouseover="this.style.color='#12203B'" onmouseout="this.style.color='#5B6472'">
                            ← Cancel & Return
                        </a>

                        <button type="submit"
                                style="background: #0C6E69; color: #ffffff; border: none; padding: 11px 24px; font-family: 'IBM Plex Mono', monospace; font-size: 12.5px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; border-radius: 8px; cursor: pointer; box-shadow: 0 4px 12px rgba(12,110,105,0.18); display: inline-flex; align-items: center; gap: 8px; transition: transform 0.15s, box-shadow 0.15s;"
                                onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 6px 16px rgba(12,110,105,0.25)';"
                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(12,110,105,0.18)';">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            {{ $testRequest->report ? 'Update & Submit' : 'Submit Report' }}
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-engineer-layout>