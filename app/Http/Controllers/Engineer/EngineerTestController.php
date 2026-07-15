<?php

namespace App\Http\Controllers\Engineer;

use App\Http\Controllers\Controller;
use App\Models\TestAssignment;
use App\Models\TestRequest;
use App\Services\ActivityLogger;
use App\Services\EngineerWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EngineerTestController extends Controller
{
    public function __construct(
        private readonly EngineerWorkflowService $workflow,
        private readonly ActivityLogger $activityLogger,
    ) {
    }

    /**
     * Display a paginated list of assigned laboratory tests.
     */
    public function assignedTests(Request $request)
    {
        $assignments = TestAssignment::with(['testRequest.user', 'testRequest.report'])
            ->where('engineer_id', $request->user()->id)
            ->latest('assigned_at')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        if ($request->expectsJson()) {
            return response()->json($assignments);
        }

        return view('engineer.assigned-tests', compact('assignments'));
    }

    /**
     * Display the testing laboratory workspace file structure.
     */
    public function showTest(Request $request, int $id)
    {
        $testRequest = $this->loadEngineerTest($id);
        $this->authorize('viewEngineer', $testRequest);

        return view('engineer.tests.show', [
            'testRequest' => $testRequest,
            'report' => $testRequest->report,
        ]);
    }

    /**
     * Start the testing sequence lifecycle.
     */
    public function startTest(Request $request, int $id)
    {
        $testRequest = $this->loadEngineerTest($id);
        $this->authorize('start', $testRequest);

        abort_if($testRequest->report?->status === 'submitted', 409, 'This report has already been submitted.');
        abort_if($testRequest->report?->status === 'approved', 409, 'This report has already been approved.');

        DB::transaction(function () use ($request, $testRequest): void {
            $testRequest->assignment?->update(['status' => 'in_progress']);

            $testRequest->update([
                'status' => 'in_progress',
                'engineer_result_status' => 'draft',
            ]);

            $testRequest->product?->update(['status' => 'Active']);

            $this->workflow->ensureDraftReport($testRequest, $request->user()->id);

            $this->activityLogger->log(
                $request->user(),
                'Test Started',
                "Testing started for {$testRequest->test_name_or_product}."
            );
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Test started successfully.']);
        }

        return redirect()
            ->route('engineer.tests.show', $testRequest)
            ->with('success', 'Test started successfully.');
    }

    /**
     * Unified Form Processor: Saves the workspace data parameters as a draft.
     */
    public function saveReportDraft(Request $request)
    {
        $validated = $request->validate([
            'test_request_id'        => ['required', 'integer', 'exists:test_requests,id'],
            'summary'                => ['nullable', 'string', 'max:2000'],
            'standard_reference'     => ['nullable', 'string', 'max:255'],
            'environment_conditions' => ['nullable', 'string', 'max:1000'],
            'observations'           => ['nullable', 'string', 'max:5000'],
            'result_status'          => ['required', 'in:pass,fail,revision'],
            'results'                => ['required', 'array', 'min:1'],
            'results.*.parameter_name' => ['required', 'string', 'max:255'],
            'results.*.measured_value' => ['required', 'numeric'],
            'results.*.expected_value' => ['required', 'string', 'max:255'],
            'results.*.status'         => ['required', 'in:pass,fail,not_applicable'],
            'attachments'            => ['nullable', 'array'],
            'attachments.*'          => ['file', 'max:10240', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,csv,txt'],
        ]);

        $testRequest = $this->loadEngineerTest((int) $validated['test_request_id']);
        $this->authorize('updateEngineerReport', $testRequest);

        DB::transaction(function () use ($request, $testRequest, $validated): void {
            $report = $this->workflow->ensureDraftReport($testRequest, $request->user()->id);

            abort_if($report->status === 'submitted', 409, 'This report has already been submitted.');
            abort_if($report->status === 'approved', 409, 'This report has already been approved.');

            // Sync structural parameter grids
            $results = $this->workflow->filteredResults($validated['results']);
            $this->workflow->replaceResults($report, $results);

            // Update master layout content structures
            $report->update([
                'observations'  => $validated['observations'] ?? '',
                'result_status' => $validated['result_status'],
                'report_data'   => $this->workflow->reportData($validated, $results),
            ]);

            // Save telemetry files and logs
            if ($request->hasFile('attachments')) {
                $this->workflow->storeAttachments($report, $request->file('attachments'));
            }

            $this->activityLogger->log(
                $request->user(),
                'Report Saved',
                "Test results and tracking observations saved for {$testRequest->test_name_or_product}."
            );
        });

        return $this->savedResponse($request, 'Test laboratory draft updated successfully.');
    }

    /**
     * Final submission transformation layer pipeline.
     */
    public function submitFinalReport(Request $request)
    {
        // Executes identical unified checks before shifting status matrix to locked states
        $validated = $request->validate([
            'test_request_id' => ['required', 'integer', 'exists:test_requests,id'],
            'summary'                => ['nullable', 'string', 'max:2000'],
            'standard_reference'     => ['nullable', 'string', 'max:255'],
            'environment_conditions' => ['nullable', 'string', 'max:1000'],
            'observations'           => ['nullable', 'string', 'max:5000'],
            'result_status'          => ['required', 'in:pass,fail,revision'],
            'results'                => ['required', 'array', 'min:1'],
            'results.*.parameter_name' => ['required', 'string', 'max:255'],
            'results.*.measured_value' => ['required', 'numeric'],
            'results.*.expected_value' => ['required', 'string', 'max:255'],
            'results.*.status'         => ['required', 'in:pass,fail,not_applicable'],
            'attachments'            => ['nullable', 'array'],
            'attachments.*'          => ['file', 'max:10240', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,csv,txt'],
        ]);

        $testRequest = $this->loadEngineerTest((int) $validated['test_request_id']);
        $this->authorize('updateEngineerReport', $testRequest);

        DB::transaction(function () use ($request, $testRequest, $validated): void {
            $report = $this->workflow->ensureDraftReport($testRequest, $request->user()->id);

            abort_if($report->status === 'submitted', 409, 'This report has already been submitted.');
            abort_if($report->status === 'approved', 409, 'This report has already been approved.');

            $results = $this->workflow->filteredResults($validated['results']);
            $this->workflow->replaceResults($report, $results);

            // Commit layout data and shift core workflows status to submitted
            $report->update([
                'observations'  => $validated['observations'] ?? '',
                'result_status' => $validated['result_status'],
                'status'        => 'submitted',
                'report_data'   => $this->workflow->reportData($validated, $results),
            ]);

            if ($request->hasFile('attachments')) {
                $this->workflow->storeAttachments($report, $request->file('attachments'));
            }

            // Lock test assignment sequence boundaries
            $testRequest->assignment?->update(['status' => 'completed']);
            $testRequest->update(['status' => 'completed']);

            $this->activityLogger->log(
                $request->user(),
                'Report Submitted',
                "Final automated verification report submitted for {$testRequest->test_name_or_product}."
            );
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Report locked and submitted successfully.']);
        }

        return redirect()->route('engineer.assigned-tests')->with('success', 'Laboratory report securely transmitted and locked.');
    }

    /**
     * Eager load complex underlying validation arrays models.
     */
    private function loadEngineerTest(int $id): TestRequest
    {
        return TestRequest::with([
            'assignment',
            'product',
            'user',
            'report.testResults',
            'report.attachments',
        ])->findOrFail($id);
    }

    /**
     * Normalized system layout response handler.
     */
    private function savedResponse(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message]);
        }

        return back()->with('success', $message);
    }
}