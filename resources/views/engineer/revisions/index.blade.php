<x-engineer-layout>
    <div class="mx-auto max-w-7xl space-y-6">
        
        {{-- Custom Notification Alert Messages Lane --}}
        @if (session('success'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 animate-pulse">
                {{ session('success') }}
            </div>
        

        @if (session('error'))
            <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                {{ session('error') }}
            </div>
        @endif

        {{-- Workstation Queue Board Container --}}
        <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-cyan-700">Revision Requests</p>
                    <h1 class="mt-2 text-2xl font-semibold text-slate-950">Reports Returned by Admin</h1>
                    <p class="text-sm text-slate-500 mt-1">Review modifications required by engineering administration logs.</p>
                </div>
                <a href="{{ route('engineer.assigned-tests') }}" class="rounded-lg border border-slate-200 px-3.5 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition-colors shadow-sm">Assigned Tests</a>
            </div>

            {{-- Data Iteration Blueprint Matrix --}}
            <div class="mt-5 divide-y divide-slate-100">
                @forelse ($reports as $report)
                    <div class="flex flex-col gap-4 py-4 first:pt-0 last:pb-0">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <p class="truncate font-medium text-slate-950 text-base">
                                        {{ $report->testRequest?->test_name_or_product ?? 'Test report' }}
                                    </p>
                                    
                                    @if($report->status == 'rejected')
                                        <span class="inline-flex items-center rounded-md bg-rose-50 px-2 py-0.5 text-xs font-semibold text-rose-700 ring-1 ring-inset ring-rose-600/10">Rejected</span>
                                    @else
                                        <span class="inline-flex items-center rounded-md bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-800 ring-1 ring-inset ring-amber-600/10">Revision Required</span>
                                    @endif
                                </div>
                                
                                <div class="mt-1 text-sm text-slate-600 flex items-center gap-2 flex-wrap">
                                    <span class="font-mono bg-slate-50 px-1.5 py-0.5 rounded text-xs border border-slate-200">
                                        {{ $report->testRequest?->sample_id ?? 'TR-'.$report->test_request_id }}
                                    </span>
                                    <span class="text-slate-300">•</span> 
                                    <span>Customer: <strong class="text-slate-900">{{ $report->testRequest?->user?->name ?? 'Customer Account' }}</strong></span>
                                </div>
                                <p class="mt-1 text-xs text-slate-400">Actioned {{ $report->updated_at?->diffForHumans() }}</p>
                            </div>
                            
                            {{-- Interactive Action Processing Grid --}}
                            <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                                @if($report->status == 'revision_required')
                                    <a href="{{ route('engineer.tests.show', $report->test_request_id) }}" class="rounded-lg bg-slate-950 px-3.5 py-2 text-xs font-semibold text-white hover:bg-slate-800 shadow-sm transition-colors">
                                        Open Revision Form
                                    </a>
                                    
                                    <form method="POST" action="{{ route('engineer.revisions.resubmit') }}" class="m-0 inline-block">
                                        @csrf
                                        <input type="hidden" name="test_report_id" value="{{ $report->id }}">
                                        <button type="submit" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors shadow-sm">
                                            Resubmit Saved Report
                                        </button>
                                    </form>
                                @else
                                    <button disabled class="rounded-lg bg-slate-100 border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-400 cursor-not-allowed">
                                        Pipeline Terminated
                                    </button>
                                @endif
                            </div>
                        </div>

                        {{-- Administrative Feedback Alert Banner (Fixed Key Mapping 🎯) --}}
                        @if($report->admin_comment || $report->admin_remarks || $report->feedback)
                            <div class="rounded-xl bg-amber-50/50 border border-amber-200/60 p-3.5 text-xs text-slate-700 leading-relaxed">
                                <div class="flex items-start gap-1.5">
                                    <span class="text-amber-700 font-bold font-mono shrink-0 uppercase tracking-wider text-[10px] bg-amber-100 px-1.5 py-0.5 rounded">Admin Note:</span>
                                    <p class="font-sans font-medium text-slate-800 pt-0.5">
                                        {{ $report->admin_comment ?? ($report->admin_remarks ?? $report->feedback) }}
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    {{-- Standard Empty State Display Frame --}}
                    <div class="rounded-lg border border-dashed border-slate-300 bg-slate-50 px-4 py-12 text-center text-sm text-slate-400 font-medium">
                        <div class="flex flex-col items-center justify-center gap-2">
                            <svg class="h-8 width-8 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>No active revision requests are pending in your workspace.</span>
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- Custom Pagination Engine Footprint --}}
            @if(method_exists($reports, 'hasPages') && $reports->hasPages())
                <div class="mt-5 border-t border-slate-100 pt-4">
                    {{ $reports->links() }}
                </div>
            @endif
        </section>
    </div>
</x-engineer-layout>