<x-engineer-layout>
    <div class="mx-auto max-w-7xl space-y-6">
        @if (session('success'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                {{ session('error') }}
            </div>
        @endif

        {{-- 1. Main Heading Hero Section --}}
        <section id="module-dashboard" class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-cyan-700">Engineer Workspace</p>
                    <h1 class="mt-2 text-2xl font-semibold text-slate-950">Assigned testing dashboard</h1>
                    <p class="mt-2 text-sm text-slate-600">Current workload, submitted reports, revisions, and activity.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('engineer.assigned-tests') }}" class="rounded-lg bg-slate-950 px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-800">Open Assigned Tests</a>
                    <a href="{{ route('engineer.revisions.index') }}" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">View Revisions</a>
                </div>
            </div>
        </section>

        {{-- 🎯 NEW FIXED: Search Functionality UI Block --}}
        <section id="dashboard-search" class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <form method="GET" action="{{ route('engineer.dashboard') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ $search ?? '' }}" 
                        placeholder="Search by Product Name, Sample ID, or Customer name..." 
                        class="w-full rounded-lg border border-slate-200 pl-10 pr-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-slate-950 focus:ring-1 focus:ring-slate-950 transition-all outline-none"
                    />
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
                
                <div class="flex items-center gap-2 shrink-0">
                    <button type="submit" class="w-full sm:w-auto rounded-lg bg-slate-950 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 transition shadow-sm">
                        Search
                    </button>
                    
                    @if(isset($search) && $search !== '')
                        <a href="{{ route('engineer.dashboard') }}" class="w-full sm:w-auto text-center rounded-lg border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 transition shadow-sm">
                            Clear
                        </a>
                    @endif
                </div>
            </form>
            
            @if(isset($search) && $search !== '')
                <div class="mt-2 flex items-center gap-1 text-xs text-slate-500">
                    <span>Showing filter query logs for:</span>
                    <span class="inline-flex items-center rounded-md bg-cyan-50 px-2 py-0.5 font-medium text-cyan-700 ring-1 ring-inset ring-cyan-600/10">"{{ $search }}"</span>
                </div>
            @endif
        </section>

        {{-- 2. Stats Section --}}
        <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-6" aria-label="Engineer statistics">
            @foreach ([
                'Assigned Tests' => $stats['assigned_tests'],
                'In Progress' => $stats['in_progress_tests'],
                'Completed' => $stats['completed_tests'],
                'Revision Requests' => $stats['revision_requests'],
                'Draft Reports' => $stats['draft_reports'],
                'Submitted Reports' => $stats['submitted_reports'],
            ] as $label => $value)
                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-950">{{ $value }}</p>
                </div>
            @endforeach
        </section>

        {{-- 3. Recent Assigned Tests Table Block --}}
        <section id="module-assigned-tests" class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-semibold text-slate-950">Recent Assigned Tests</h2>
                    <p class="mt-1 text-sm text-slate-500">Latest work assigned to your account.</p>
                </div>
                <a href="{{ route('engineer.assigned-tests') }}" class="text-sm font-semibold text-cyan-700 hover:text-cyan-900">View all</a>
            </div>

            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Test</th>
                            <th class="px-4 py-3">Customer</th>
                            <th class="px-4 py-3">Assignment</th>
                            <th class="px-4 py-3">Report</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($assignments as $assignment)
                            @php($test = $assignment->testRequest)
                            <tr>
                                <td class="px-4 py-3">
                                    {{-- 🎯 FIXED: Changed test_name_or_product to product_name --}}
                                    <p class="font-medium text-slate-950">{{ $test?->product_name ?? 'Test request' }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $test?->sample_id ?? 'TR-'.$assignment->test_request_id }}</p>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $test?->user?->name ?? 'Customer' }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-md bg-cyan-50 px-2 py-1 text-xs font-semibold text-cyan-700 ring-1 ring-inset ring-cyan-200">{{ str_replace('_', ' ', ucfirst($assignment->status)) }}</span>
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    @if($test?->report?->status == 'rejected')
                                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-red-700 bg-red-50 px-2 py-0.5 rounded-md ring-1 ring-inset ring-red-200">Rejected</span>
                                    @elseif($test?->report?->status == 'revision_required')
                                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-md ring-1 ring-inset ring-amber-200">Revision Required</span>
                                    @else
                                        {{ str_replace('_', ' ', ucfirst($test?->report?->status ?? 'draft')) }}
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if ($test)
                                        <a href="{{ route('engineer.tests.show', $test) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Open</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">No assigned tests matching your criteria.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- 4. Bottom Split Layout Module --}}
        <section class="grid grid-cols-1 gap-6 xl:grid-cols-2">
            <div id="module-revision-requests" class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-slate-950">Reports Returned by Admin</h2>
                <p class="mt-1 text-xs text-slate-500 mb-4">Action logs requiring modification, structural overhaul or re-evaluations.</p>
                
                <div class="divide-y divide-slate-100">
                    @forelse ($revisionReports as $report)
                        <div class="flex flex-col gap-2 py-4 first:pt-0 last:pb-0">
                            <div class="flex items-start justify-between gap-4">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <p class="font-medium text-slate-950 truncate max-w-[240px] sm:max-w-xs">
                                            {{-- 🎯 FIXED: Changed test_name_or_product to product_name --}}
                                            {{ $report->testRequest?->product_name ?? 'Test report' }}
                                        </p>
                                        @if($report->status == 'rejected')
                                            <span class="inline-flex items-center rounded-md bg-rose-50 px-1.5 py-0.5 text-xs font-medium text-rose-700 ring-1 ring-inset ring-rose-600/10">Rejected</span>
                                        @else
                                            <span class="inline-flex items-center rounded-md bg-amber-50 px-1.5 py-0.5 text-xs font-medium text-amber-800 ring-1 ring-inset ring-amber-600/10">Revision</span>
                                        @endif
                                    </div>
                                    <p class="mt-1 text-xs text-slate-400">Actioned {{ $report->updated_at?->diffForHumans() }}</p>
                                </div>
                                
                                @if($report->status == 'revision_required')
                                    <a href="{{ route('engineer.tests.show', $report->testRequest) }}" class="shrink-0 rounded-lg bg-slate-950 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800 shadow-sm transition-all">Revise</a>
                                @else
                                    <span class="text-xs text-slate-400 font-medium px-2 py-1 bg-slate-50 border rounded-md cursor-not-allowed">Closed</span>
                                @endif
                            </div>
                            
                            @if($report->admin_remarks || $report->feedback)
                                <div class="rounded-md bg-slate-50 border border-slate-100 p-2.5 mt-1 text-xs text-slate-600 leading-relaxed">
                                    <strong class="text-slate-800">Admin Log:</strong> {{ $report->admin_remarks ?? $report->feedback }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="rounded-lg border border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">No revision requests found matching your query.</div>
                    @endforelse
                </div>
            </div>

            {{-- 5. Activity Logs Module --}}
            <div id="module-activity-log" class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-slate-950">Activity Log</h2>
                <p class="mt-1 text-xs text-slate-500 mb-4">Audit history trace logs processed via this terminal.</p>
                
                <div class="divide-y divide-slate-100">
                    @forelse ($activityLogs as $activity)
                        <div class="py-3 first:pt-0 last:pb-0">
                            <div class="flex items-start justify-between gap-4">
                                <p class="font-medium text-slate-950">{{ $activity->action }}</p>
                                <time class="shrink-0 text-xs text-slate-500">{{ $activity->created_at?->diffForHumans() }}</time>
                            </div>
                            <p class="mt-1 text-sm text-slate-600">{{ $activity->description }}</p>
                        </div>
                    @empty
                        <div class="rounded-lg border border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">No activity has been logged yet.</div>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
</x-engineer-layout>