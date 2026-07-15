<?php

namespace App\Http\Controllers\Engineer;

use App\Http\Controllers\Controller;
use App\Models\TestRequest;
use App\Services\ActivityLogger;
use App\Services\EngineerWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TestReportController extends Controller
{
    public function __construct(
        private readonly EngineerWorkflowService $workflow,
        private readonly ActivityLogger $activityLogger,
    ) {
    }

    /**
     * Initializes or showcases the active testing laboratory workspace.
     */
    public function createReport(Request $request, int $test_id)
    {
        $testRequest = TestRequest::with(['assignment', 'user', 'product', 'report.testResults', 'report.attachments'])
            ->findOrFail($test_id);

        $this->authorize('updateEngineerReport', $testRequest);

        $report = $this->workflow->ensureDraftReport($testRequest, $request->user()->id);
        $testRequest->setRelation('report', $report->load(['testResults', 'attachments']));

        return view('engineer.tests.show', compact('testRequest', 'report'));
    }

    /**
     * Saves the workspace parameters dynamically as a fluid draft context.
     */
    public function saveDraft(Request $request)
    {
        $validated = $this->draftValidation($request);

        $testRequest = TestRequest::with(['assignment', 'report.testResults', 'report.attachments'])
            ->findOrFail($validated['test_request_id']);

        $this->authorize('updateEngineerReport', $testRequest);

        DB::transaction(function () use ($request, $testRequest, $validated): void {
            $report = $this->workflow->ensureDraftReport($testRequest, $request->user()->id);

            abort_if($report->status === 'submitted', 409, 'This report has already been submitted.');
            abort_if($report->status === 'approved', 409, 'This report has already been approved.');

            // Clean data pollution before parsing array parameters to the service layers
            $rawResults = $validated['results'] ?? [];
            $sanitizedResults = array_filter($rawResults, function ($row) {
                return !empty($row['parameter_name']);
            });

            $results = $this->workflow->filteredResults($sanitizedResults);

            if (!empty($results)) {
                $this->workflow->replaceResults($report, $results);
            }

            $report->update([
                'report_data'   => $this->workflow->reportData($validated, $results),
                'observations'  => $validated['observations'] ?? $report->observations,
                'result_status' => $validated['result_status'] ?? $report->result_status,
                'status'        => $report->status === 'revision_required' ? 'revision_required' : 'draft',
            ]);

            if ($request->hasFile('attachments')) {
                $this->workflow->storeAttachments($report, $request->file('attachments'));
            }

            $this->activityLogger->log(
                $request->user(),
                'Report Saved',
                "Draft laboratory metrics securely updated for {$testRequest->test_name_or_product}."
            );
        });

        // Keeps the workspace layout anchored instead of ejecting the engineer to dashboard view
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Draft updates synced successfully.']);
        }

        return back()->with('success', 'Draft progress safely stored.');
    }

    /**
     * Commits testing metrics and advances the document pipeline state to validation queue.
     */
    public function submitReport(Request $request)
    {
        $validated = $this->submissionValidation($request);

        $testRequest = TestRequest::with(['assignment', 'product', 'report.testResults', 'report.attachments'])
            ->findOrFail($validated['test_request_id']);

        $this->authorize('updateEngineerReport', $testRequest);

        DB::transaction(function () use ($request, $testRequest, $validated): void {
            $report = $this->workflow->ensureDraftReport($testRequest, $request->user()->id);

            abort_if($report->status === 'submitted', 409, 'This report has already been submitted.');
            abort_if($report->status === 'approved', 409, 'This report has already been approved.');

            $results = $this->workflow->filteredResults($validated['results']);
            $this->workflow->replaceResults($report, $results);

            $report->update([
                'report_data'   => $this->workflow->reportData($validated, $results),
                'observations'  => $validated['observations'],
                'result_status' => $validated['result_status'],
            ]);

            if ($request->hasFile('attachments')) {
                $this->workflow->storeAttachments($report, $request->file('attachments'));
            }

            $isRevision = $report->status === 'revision_required';
            
            // Core processing lifecycle transition execution via workflow system
            $this->workflow->submit($report, $isRevision);

            // Cascade state locking signals cleanly into connected systems tables
            $testRequest->assignment?->update(['status' => 'completed']);
            $testRequest->update(['status' => 'completed']);

            $this->activityLogger->log(
                $request->user(),
                $isRevision ? 'Revision Resubmitted' : 'Report Submitted',
                ($isRevision ? 'Revision report' : 'Report') . " submitted for {$testRequest->test_name_or_product}."
            );
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Laboratory report successfully locking state transmitted.']);
        }

        return redirect()
            ->route('engineer.assigned-tests')
            ->with('success', 'Laboratory testing files securely locked and dispatched for validation check.');
    }

    /**
     * Context-aware parameters filtration validation map for draft configurations.
     */
    private function draftValidation(Request $request): array
    {
        return $request->validate([
            'test_request_id'                  => ['required', 'integer', 'exists:test_requests,id'],
            'summary'                          => ['nullable', 'string', 'max:2000'],
            'standard_reference'               => ['nullable', 'string', 'max:255'],
            'environment_conditions'           => ['nullable', 'string', 'max:1000'],
            'observations'                     => ['nullable', 'string', 'max:5000'],
            'result_status'                    => ['nullable', 'in:pass,fail,revision'],
            'results'                          => ['nullable', 'array'],
            'results.*.parameter_name'         => ['nullable', 'required_with:results.*.measured_value', 'string', 'max:255'],
            'results.*.measured_value'         => ['nullable', 'numeric'],
            'results.*.expected_value'         => ['nullable', 'string', 'max:255'],
            'results.*.status'                 => ['nullable', 'in:pass,fail,not_applicable'],
            'attachments'                      => ['nullable', 'array'],
            'attachments.*'                    => ['file', 'max:10240', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,csv,txt'],
        ]);
    }

    /**
     * Context-aware strict authorization checking array maps for absolute submission.
     */
    private function submissionValidation(Request $request): array
    {
        return $request->validate([
            'test_request_id'                  => ['required', 'integer', 'exists:test_requests,id'],
            'summary'                          => ['nullable', 'string', 'max:2000'],
            'standard_reference'               => ['nullable', 'string', 'max:255'],
            'environment_conditions'           => ['nullable', 'string', 'max:1000'],
            'observations'                     => ['required', 'string', 'max:5000'],
            'result_status'                    => ['required', 'in:pass,fail,revision'],
            'results'                          => ['required', 'array', 'min:1'],
            'results.*.parameter_name'         => ['required', 'string', 'max:255'],
            'results.*.measured_value'         => ['required', 'numeric'],
            'results.*.expected_value'         => ['required', 'string', 'max:255'],
            'results.*.status'                 => ['required', 'in:pass,fail,not_applicable'],
            'attachments'                      => ['nullable', 'array'],
            'attachments.*'                    => ['file', 'max:10240', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,csv,txt'],
        ]);
    }
}