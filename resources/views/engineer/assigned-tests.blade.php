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

        <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-cyan-700">Assigned Tests</p>
                    <h1 class="mt-2 text-2xl font-semibold text-slate-950">Testing Queue</h1>
                    <p class="text-sm text-slate-500 mt-1">Manage and execute real-time industrial diagnostics pipeline assignments.</p>
                </div>
                <a href="{{ route('engineer.dashboard') }}" class="rounded-lg border border-slate-200 px-3.5 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition-colors shadow-sm">Dashboard</a>
            </div>

            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Test</th>
                            <th class="px-4 py-3">Customer</th>
                            <th class="px-4 py-3">Priority</th>
                            <th class="px-4 py-3">Assignment Status</th>
                            <th class="px-4 py-3">Report Status</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($assignments as $assignment)
                            @php($test = $assignment->testRequest)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                
                                <td class="px-4 py-3">
                                    <p class="font-medium text-slate-950">{{ $test?->test_name_or_product ?? 'Test request' }}</p>
                                    <p class="mt-1 text-xs font-mono text-slate-400">{{ $test?->sample_id ?? 'TR-'.$assignment->test_request_id }}</p>
                                </td>
                                
                                <td class="px-4 py-3 text-slate-600 font-medium">
                                    {{ $test?->user?->name ?? 'Customer' }}
                                </td>
                                
                                <td class="px-4 py-3">
                                    @php($priority = strtolower($test?->priority ?? 'normal'))
                                    @if($priority == 'high' || $priority == 'critical')
                                        <span class="inline-flex items-center rounded-md bg-rose-50 px-2 py-1 text-xs font-semibold text-rose-700 ring-1 ring-inset ring-rose-600/10 uppercase tracking-wider text-[10px]">High</span>
                                    @elseif($priority == 'medium')
                                        <span class="inline-flex items-center rounded-md bg-amber-50 px-2 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-600/10 uppercase tracking-wider text-[10px]">Medium</span>
                                    @else
                                        <span class="inline-flex items-center rounded-md bg-slate-50 px-2 py-1 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-600/10 uppercase tracking-wider text-[10px]">Normal</span>
                                    @endif
                                </td>
                                
                                <td class="px-4 py-3">
                                    <span class="rounded-md bg-cyan-50 px-2 py-1 text-xs font-semibold text-cyan-700 ring-1 ring-inset ring-cyan-200">
                                        {{ str_replace('_', ' ', ucfirst($assignment->status)) }}
                                    </span>
                                </td>
                                
                                <td class="px-4 py-3">
                                    @php($reportStatus = strtolower($test?->report?->status ?? 'draft'))
                                    @if($reportStatus == 'rejected')
                                        <span class="inline-flex items-center gap-1 rounded-md bg-red-50 px-2 py-1 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-200">
                                            <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                                            Rejected
                                        </span>
                                    @elseif($reportStatus == 'revision_required')
                                        <span class="inline-flex items-center gap-1 rounded-md bg-amber-50 px-2 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            Revision Req.
                                        </span>
                                    @elseif($reportStatus == 'submitted')
                                        <span class="inline-flex items-center gap-1 rounded-md bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                            Submitted
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-md bg-slate-100 px-2 py-1 text-xs font-medium text-slate-600">
                                            {{ str_replace('_', ' ', ucfirst($reportStatus)) }}
                                        </span>
                                    @endif
                                </td>
                                
                                <td class="px-4 py-3 text-right">
                                    @if ($test)
                                        <a href="{{ route('engineer.tests.show', $test) }}" class="rounded-lg bg-slate-950 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-slate-800 shadow-sm transition-all inline-block">
                                            Open
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-12 text-center text-slate-400 font-medium border-2 border-dashed border-slate-100 rounded-xl">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <span class="material-symbols-outlined text-slate-300 text-4xl">biotech</span>
                                        <span>No active diagnostic assignments found in your queue.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5 border-t border-slate-100 pt-4">
                {{ $assignments->links() }}
            </div>
        </section>
    </div>
</x-engineer-layout>