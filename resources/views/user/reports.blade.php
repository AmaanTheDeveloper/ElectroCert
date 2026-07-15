@extends('user.sidebar');
@section('userContent')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap');

    .ar-font-display { font-family: 'Space Grotesk', sans-serif; }
    .ar-font-data    { font-family: 'IBM Plex Mono', monospace; }
    .ar-font-body    { font-family: 'IBM Plex Sans', sans-serif; }

    .ar-ruled {
        background-image: repeating-linear-gradient(
            to bottom,
            rgba(18,32,59,0.045) 0px,
            rgba(18,32,59,0.045) 1px,
            transparent 1px,
            transparent 28px
        );
    }

    .ar-stamp {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.35rem 0.9rem;
        font-family: 'IBM Plex Mono', monospace;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.14em;
        border-radius: 0.3rem;
        border: 2px double currentColor;
        white-space: nowrap;
    }
    .ar-stamp-pass { color: #2F7A5C; background: rgba(47,122,92,0.07); }
    .ar-stamp-fail { color: #A63333; background: rgba(166,51,51,0.07); }

    .ar-seal {
        width: 5rem;
        height: 5rem;
        border-radius: 9999px;
        border: 2px double #0C6E69;
        color: #0C6E69;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        transform: rotate(-4deg);
        flex-shrink: 0;
    }
</style>

<div class="ar-font-body bg-[#FBFAF7] min-h-full p-6 sm:p-8 lg:p-10">
    <div class="max-w-7xl mx-auto">

        <!-- Header -->
        <div class="relative overflow-hidden rounded-2xl border border-[#DCD6C8] bg-white px-6 sm:px-8 py-7 mb-8 ar-ruled">
            <div class="flex items-start justify-between gap-6 flex-wrap">
                <div>
                    <p class="ar-font-data text-[11px] uppercase tracking-[0.2em] text-[#0C6E69] mb-2">
                        Laboratory Records
                    </p>
                    <h2 class="ar-font-display text-3xl font-bold text-[#12203B]">
                        Analytical Test Reports
                    </h2>
                    <p class="text-sm text-[#5B6472] mt-2 max-w-md">
                        Every report your samples have earned — reviewed, signed, and ready to download.
                    </p>
                </div>

                <div class="ar-seal">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="ar-font-data text-[8px] uppercase tracking-wider mt-1">Verified</span>
                </div>
            </div>
        </div>

        <!-- Instrument Readout -->
        <div class="rounded-2xl border border-[#DCD6C8] bg-[#F7F5F0] overflow-hidden mb-8 ar-ruled">
            <div class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-[#DCD6C8]">

                <div class="p-6">
                    <div class="h-1 w-8 rounded-full bg-[#12203B] mb-3"></div>
                    <p class="ar-font-data text-[11px] uppercase tracking-[0.15em] text-[#5B6472]">Total Samples</p>
                    <p class="ar-font-display text-4xl font-bold text-[#12203B] mt-1">
                        {{ $myReports->count() }}
                    </p>
                </div>

                <div class="p-6">
                    <div class="h-1 w-8 rounded-full bg-[#2F7A5C] mb-3"></div>
                    <p class="ar-font-data text-[11px] uppercase tracking-[0.15em] text-[#5B6472]">Passed</p>
                    <p class="ar-font-display text-4xl font-bold text-[#2F7A5C] mt-1">
                        {{ $myReports->where('result_status','pass')->count() }}
                    </p>
                </div>

                <div class="p-6">
                    <div class="h-1 w-8 rounded-full bg-[#A63333] mb-3"></div>
                    <p class="ar-font-data text-[11px] uppercase tracking-[0.15em] text-[#5B6472]">Failed</p>
                    <p class="ar-font-display text-4xl font-bold text-[#A63333] mt-1">
                        {{ $myReports->where('result_status','!=','pass')->count() }}
                    </p>
                </div>

            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-[#DCD6C8] overflow-hidden">

            <div class="px-6 py-5 border-b border-[#DCD6C8] flex items-baseline justify-between flex-wrap gap-1">
                <h3 class="ar-font-display text-lg font-bold text-[#12203B]">
                    Specimen Ledger
                </h3>
                <p class="ar-font-data text-[11px] uppercase tracking-[0.12em] text-[#5B6472]">
                    Most recent first
                </p>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full">
                    <thead>
                        <tr class="bg-[#F7F5F0] border-b border-[#DCD6C8]">
                            <th class="px-6 py-4 text-left ar-font-data text-[10px] font-semibold text-[#5B6472] uppercase tracking-[0.12em]">
                                Sample ID
                            </th>

                            <th class="px-6 py-4 text-left ar-font-data text-[10px] font-semibold text-[#5B6472] uppercase tracking-[0.12em]">
                                Report Summary
                            </th>

                            <th class="px-6 py-4 text-left ar-font-data text-[10px] font-semibold text-[#5B6472] uppercase tracking-[0.12em]">
                                Remarks
                            </th>

                            <th class="px-6 py-4 text-left ar-font-data text-[10px] font-semibold text-[#5B6472] uppercase tracking-[0.12em]">
                                Verdict
                            </th>

                            <th class="px-6 py-4 text-right ar-font-data text-[10px] font-semibold text-[#5B6472] uppercase tracking-[0.12em]">
                                Document
                            </th>
                        </tr>
                    </thead>

                  <tbody>
    @forelse($myReports as $report)
        @php
            // Model mein cast laga hua hai, isliye $report->report_data seedha array hai
            $data = is_array($report->report_data) ? $report->report_data : [];
            $summary = $data['summary'] ?? 'Analytical Test Evaluation Report';
            $isPass = strtolower($report->result_status ?? '') == 'pass';
        @endphp

        <tr class="border-b border-slate-100 hover:bg-[#FBFAF7] transition border-l-4 {{ $isPass ? 'border-l-[#2F7A5C]' : 'border-l-[#A63333]' }}">
            
            <td class="px-6 py-5">
                <span class="inline-flex items-center gap-1.5 ar-font-data text-xs font-semibold text-[#12203B] bg-[#F7F5F0] border border-[#DCD6C8] rounded px-2.5 py-1.5">
                    <span class="text-[#5B6472]">ID</span>#{{ sprintf('%04d', $report->test_request_id) }}
                </span>
            </td>

            <td class="px-6 py-5">
                <h4 class="font-semibold text-[#12203B]">
                    {{ \Illuminate\Support\Str::limit($summary, 70) }}
                </h4>
                <p class="ar-font-data text-xs text-[#5B6472] mt-1">
                    {{ optional($report->created_at)->format('d M Y') }}
                </p>
            </td>

            <td class="px-6 py-5 text-[#5B6472] text-sm">
                {{ \Illuminate\Support\Str::limit($report->observations ?? 'No remarks available.', 70) }}
            </td>

            <td class="px-6 py-5">
                <span class="ar-stamp {{ $isPass ? 'ar-stamp-pass' : 'ar-stamp-fail' }}">
                    {{ $isPass ? 'Pass' : 'Fail' }}
                </span>
            </td>

            <td class="px-6 py-5 text-right">
                <a href="{{ route('user.reports.download', $report->id) }}" 
                   class="inline-flex items-center gap-2 ar-font-data text-xs font-semibold uppercase tracking-wide px-4 py-2.5 bg-[#0C6E69] hover:bg-[#0A5854] text-white rounded-lg transition-all hover:-translate-y-0.5 hover:shadow-lg hover:shadow-[#0C6E69]/20">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v12m0 0l-4-4m4 4l4-4M5 20h14" />
                    </svg>
                    PDF
                </a>
            </td>
        </tr>

    @empty
        <tr>
            <td colspan="5" class="py-20 text-center">
                <svg class="w-14 h-14 mx-auto text-[#0C6E69]/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3h6m-5 0v6.5L6.5 17a2 2 0 001.8 3h7.4a2 2 0 001.8-3L14 9.5V3" />
                </svg>
                <h3 class="ar-font-display mt-4 text-lg font-bold text-[#12203B]">No specimens logged yet</h3>
                <p class="text-[#5B6472] mt-2 text-sm">Completed reports will appear here as soon as testing wraps up.</p>
            </td>
        </tr>
    @endforelse
</tbody>
                </table>

            </div>

            @if(method_exists($myReports, 'links'))
                <div class="p-6 border-t border-[#DCD6C8] ar-font-data text-sm">
                    {{ $myReports->links() }}
                </div>
            @endif

        </div>

    </div>
</div>

@endsection