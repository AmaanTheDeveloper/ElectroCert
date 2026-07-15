@php
    $report = $report ?? $testRequest->report;
    $locked = in_array($report?->status, ['submitted', 'approved'], true);
    $savedRows = old('results');

    if (! is_array($savedRows)) {
        $savedRows = $report?->testResults?->map(fn ($result) => [
            'parameter_name' => $result->parameter_name,
            'measured_value' => $result->measured_value,
            'expected_value' => $result->expected_value,
            'status' => $result->status,
        ])->all() ?? [];
    }

    // Baseline compliance requirements array context framework injection
    while (count($savedRows) < 3) {
        $savedRows[] = ['parameter_name' => '', 'measured_value' => '', 'expected_value' => '', 'status' => 'pass'];
    }
@endphp

<x-engineer-layout>
    <div class="mx-auto max-w-7xl space-y-6">
        
        @if (session('success'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-sm">
                <div class="font-semibold text-rose-900 mb-1">Validation tracking identified exceptions:</div>
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                <div>
                    <span class="inline-flex items-center rounded-md bg-cyan-50 px-2 py-1 text-xs font-mono font-bold text-cyan-800 border border-cyan-200/60 uppercase tracking-wide">
                        {{ $testRequest->sample_id ?? 'TR-'.$testRequest->id }}
                    </span>
                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-950">{{ $testRequest->test_name_or_product }}</h1>
                    <p class="mt-2 max-w-4xl text-sm leading-relaxed text-slate-600 whitespace-pre-line">{{ $testRequest->product_details ?: 'Product testing scope and specifications parameters have not been specified.' }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2 lg:shrink-0">
                    @if ($testRequest->assignment?->status === 'assigned')
                        <form method="POST" action="{{ route('engineer.tests.start', $testRequest) }}" style="margin: 0;">
                            @csrf
                            <button type="submit" class="rounded-lg bg-slate-950 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 transition-colors">Start Test Laboratory Sequence</button>
                        </form>
                    @endif
                    <a href="{{ route('engineer.assigned-tests') }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition-colors">Back to Queue</a>
                </div>
            </div>

            <dl class="mt-6 grid gap-4 grid-cols-2 lg:grid-cols-4 border-t border-slate-100 pt-5">
                <div class="rounded-xl bg-slate-50 border border-slate-200/50 p-3">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Customer Client</dt>
                    <dd class="mt-1.5 text-sm font-bold text-slate-900 truncate">{{ $testRequest->user?->name ?? 'Customer' }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 border border-slate-200/50 p-3">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Priority Level</dt>
                    <dd class="mt-1.5 text-sm font-bold text-slate-900">
                        <span class="{{ $testRequest->priority === 'high' ? 'text-rose-600' : 'text-slate-900' }}">
                            {{ ucfirst($testRequest->priority ?? 'normal') }}
                        </span>
                    </dd>
                </div>
                <div class="rounded-xl bg-slate-50 border border-slate-200/50 p-3">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Assignment Core State</dt>
                    <dd class="mt-1.5 text-sm font-bold text-slate-900">{{ str_replace('_', ' ', ucfirst($testRequest->assignment?->status ?? 'assigned')) }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 border border-slate-200/50 p-3">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Report Registry Token</dt>
                    <dd class="mt-1.5 text-sm font-bold text-slate-900">
                        <span class="inline-flex items-center gap-1">
                            <span class="h-1.5 w-1.5 rounded-full {{ $locked ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                            {{ str_replace('_', ' ', ucfirst($report?->status ?? 'draft')) }}
                        </span>
                    </dd>
                </div>
            </dl>
        </section>

        <form method="POST" action="{{ route('engineer.reports.save') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <input type="hidden" name="test_request_id" value="{{ $testRequest->id }}">
            @if($report?->id)
                <input type="hidden" name="test_report_id" value="{{ $report->id }}">
            @endif

            <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-base font-semibold text-slate-950 mb-4 border-b border-slate-100 pb-2">Technical Laboratory Overviews</h3>
                <div class="grid gap-5 lg:grid-cols-3">
                    <div>
                        <label class="text-sm font-semibold text-slate-700" for="summary">Report Summary</label>
                        <textarea id="summary" name="summary" rows="5" class="mt-2 w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-cyan-600 focus:ring-cyan-600 disabled:bg-slate-50 disabled:text-slate-500" @disabled($locked)>{{ old('summary', $report?->report_data['summary'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-slate-700" for="standard_reference">Standard Reference</label>
                        <input id="standard_reference" name="standard_reference" value="{{ old('standard_reference', $report?->report_data['standard_reference'] ?? '') }}" class="mt-2 w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-cyan-600 focus:ring-cyan-600 disabled:bg-slate-50 disabled:text-slate-500" @disabled($locked)>

                        <label class="mt-4 block text-sm font-semibold text-slate-700" for="environment_conditions">Environment Conditions</label>
                        <textarea id="environment_conditions" name="environment_conditions" rows="3" class="mt-2 w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-cyan-600 focus:ring-cyan-600 disabled:bg-slate-50 disabled:text-slate-500" @disabled($locked)>{{ old('environment_conditions', $report?->report_data['environment_conditions'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-slate-700" for="observations">Observations</label>
                        <textarea id="observations" name="observations" rows="5" class="mt-2 w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-cyan-600 focus:ring-cyan-600 disabled:bg-slate-50 disabled:text-slate-500" @disabled($locked)>{{ old('observations', $report?->observations ?? '') }}</textarea>

                        <label class="mt-4 block text-sm font-semibold text-slate-700" for="result_status">Result Status Evaluation</label>
                        <select id="result_status" name="result_status" class="mt-2 w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-cyan-600 focus:ring-cyan-600 disabled:bg-slate-50 disabled:text-slate-500" @disabled($locked)>
                            @foreach (['pass' => 'Pass', 'fail' => 'Fail', 'revision' => 'Revision Needed'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('result_status', $report?->result_status ?? 'revision') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h2 class="text-base font-semibold text-slate-950">Test Results Parameters Grid</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Provide detailed analysis values. Measured parameters must be strictly numeric expressions.</p>
                    </div>
                </div>
                
                <div class="mt-4 overflow-x-auto engineer-scroll">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                            <tr>
                                <th scope="col" class="px-4 py-3 min-w-[240px]">Parameter Name / Scope</th>
                                <th scope="col" class="px-4 py-3 min-w-[160px]">Measured Value</th>
                                <th scope="col" class="px-4 py-3 min-w-[160px]">Expected Value Target</th>
                                <th scope="col" class="px-4 py-3 min-w-[140px]">Status Evaluation</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($savedRows as $index => $row)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-3 py-2.5">
                                        <input type="text" autocomplete="off" name="results[{{ $index }}][parameter_name]" value="{{ $row['parameter_name'] ?? '' }}" placeholder="e.g., Insulation Resistance" class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-cyan-600 focus:ring-cyan-600 disabled:bg-slate-50 disabled:text-slate-400" @disabled($locked) required>
                                    </td>
                                    <td class="px-3 py-2.5">
                                        <input type="number" step="any" autocomplete="off" name="results[{{ $index }}][measured_value]" value="{{ $row['measured_value'] ?? '' }}" placeholder="0.00" class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-cyan-600 focus:ring-cyan-600 disabled:bg-slate-50 disabled:text-slate-400" @disabled($locked) required>
                                    </td>
                                    <td class="px-3 py-2.5">
                                        <input type="text" autocomplete="off" name="results[{{ $index }}][expected_value]" value="{{ $row['expected_value'] ?? '' }}" placeholder="e.g., > 500 MΩ" class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-cyan-600 focus:ring-cyan-600 disabled:bg-slate-50 disabled:text-slate-400" @disabled($locked) required>
                                    </td>
                                    <td class="px-3 py-2.5">
                                        <select name="results[{{ $index }}][status]" class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-cyan-600 focus:ring-cyan-600 disabled:bg-slate-50 disabled:text-slate-400" @disabled($locked)>
                                            @foreach (['pass' => 'Pass', 'fail' => 'Fail', 'not_applicable' => 'N/A'] as $value => $label)
                                                <option value="{{ $value }}" @selected(($row['status'] ?? 'pass') === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-base font-semibold text-slate-950 mb-4 border-b border-slate-100 pb-2">Evidence & Lab Attachments</h3>
                <div class="grid gap-6 lg:grid-cols-2">
                    <div>
                        <label class="text-sm font-semibold text-slate-700" for="attachments">Upload Laboratory Artifacts</label>
                        <div class="mt-2 block w-full rounded-lg border border-dashed border-slate-300 bg-slate-50/50 p-4 text-center">
                            <input id="attachments" type="file" name="attachments[]" multiple class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-md file:border-0 file:bg-slate-950 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white file:hover:bg-slate-800 file:cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed" @disabled($locked)>
                            <p class="text-xs text-slate-400 mt-2">Multi-file uploading enabled. Support structures include structural documents, CSV charts and device telemetry logs.</p>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-slate-700">Currently Stored Lab Files Matrix</h4>
                        <div class="mt-2 space-y-2 max-h-[140px] overflow-y-auto engineer-scroll pr-1">
                            @forelse ($report?->attachments ?? [] as $attachment)
                                <a href="{{ Storage::disk('public')->url($attachment->file_path) }}" target="_blank" class="flex items-center justify-between gap-3 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-cyan-700 hover:bg-slate-50 transition-colors">
                                    <span class="truncate font-medium">{{ $attachment->original_name ?? basename($attachment->file_path) }}</span>
                                    <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </a>
                            @empty
                                <div class="rounded-lg border border-dashed border-slate-300 bg-slate-50 px-3 py-5 text-center text-sm text-slate-400 font-medium">
                                    No active laboratory verification documentation loaded.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                @unless ($locked)
                    <div class="mt-6 flex flex-wrap justify-end gap-2 border-t border-slate-100 pt-4">
                        <button type="submit" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition-colors">
                            Save Draft State
                        </button>
                        <button type="submit" formaction="{{ route('engineer.reports.submit') }}" class="rounded-lg bg-slate-950 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 transition-colors">
                            Submit Final Report
                        </button>
                    </div>
                @endunless
            </section>
        </form>
    </div>
</x-engineer-layout>