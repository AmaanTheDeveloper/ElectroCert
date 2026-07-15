<?php

namespace App\Http\Controllers\Engineer;

use App\Http\Controllers\Controller;
use App\Models\TestReport;
use App\Services\ActivityLogger;
use App\Services\EngineerWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RevisionController extends Controller
{
    public function __construct(
        private readonly EngineerWorkflowService $workflow,
        private readonly ActivityLogger $activityLogger,
    ) {
    }

    /**
     * Display a paginated registry of reports flagged for revision.
     */
    public function revisionList(Request $request)
    {
        $reports = TestReport::with(['testRequest.user', 'testResults', 'attachments'])
            ->where('engineer_id', $request->user()->id)
            ->where('status', 'revision_required')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->expectsJson()) {
            return response()->json($reports);
        }

        return view('engineer.revisions.index', compact('reports'));
    }

    /**
     * Saves the revised workflow entries as a draft.
     */
    public function saveRevisionDraft(Request $request)
    {
        $validated = $this->validateRevision($request);

        $report = TestReport::with(['testRequest.assignment', 'testRequest.product'])
            ->findOrFail($validated['test_report_id']);

        $this->authorize('update', $report);

        abort_if(in_array($report->status, ['submitted', 'approved'], true), 409, 'This report cannot be modified as it is already submitted or approved.');

        DB::transaction(function () use ($request, $report, $validated): void {
            $results = $this->workflow->filteredResults($validated['results']);
            $this->workflow->replaceResults($report, $results);

            $report->update([
                'report_data'   => $this->workflow->reportData($validated, $results),
                'observations'  => $validated['observations'],
                'result_status' => $validated['result_status'],
            ]);

            // Keep status tracking fluid inside engineer workstation scope
            $report->testRequest->assignment?->update(['status' => 'in_progress']);
            $report->testRequest->update(['status' => 'in_progress']);

            if ($request->hasFile('attachments')) {
                $this->workflow->storeAttachments($report, $request->file('attachments'));
            }

            $this->activityLogger->log(
                $request->user(),
                'Revision Draft Saved',
                "Revision draft updates saved for {$report->testRequest->test_name_or_product}."
            );
        });

        return $this->response($request, 'Revision changes saved successfully as draft.');
    }

    /**
     * Commits layout parameters and moves the revision status back to the administrative validation queue.
     */
    public function resubmitRevision(Request $request)
    {
        $validated = $this->validateRevision($request);

        $report = TestReport::with(['testRequest.assignment', 'testRequest.product', 'testResults'])
            ->findOrFail($validated['test_report_id']);

        $this->authorize('update', $report); // Using update policy for continuous data modifications

        abort_if(in_array($report->status, ['submitted', 'approved'], true), 409, 'This report has already been processed.');
        abort_if(blank($validated['observations']), 422, 'Observations are strictly required before resubmission.');

        DB::transaction(function () use ($request, $report, $validated): void {
            $results = $this->workflow->filteredResults($validated['results']);
            $this->workflow->replaceResults($report, $results);

            // Update master record metrics and lock state to submitted
            $report->update([
                'report_data'   => $this->workflow->reportData($validated, $results),
                'observations'  => $validated['observations'],
                'result_status' => $validated['result_status'],
                'status'        => 'submitted',
            ]);

            if ($request->hasFile('attachments')) {
                $this->workflow->storeAttachments($report, $request->file('attachments'));
            }

            // Sync test requests and layout contexts cleanly for administrative panels
            $report->testRequest->assignment?->update(['status' => 'completed']);
            $report->testRequest->update(['status' => 'completed']);

            $this->activityLogger->log(
                $request->user(),
                'Revision Resubmitted',
                "Revised laboratory report smoothly transmitted for {$report->testRequest->test_name_or_product}."
            );
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Revision compiled and securely sent back to admin queue.']);
        }

        return redirect()->route('engineer.revisions.index')->with('success', 'Revision compiled and securely sent back to admin.');
    }

    /**
     * Consolidated Internal Request Validation Rules Strategy.
     */
    private function validateRevision(Request $request): array
    {
        return $request->validate([
            'test_report_id'           => ['required', 'integer', 'exists:test_reports,id'],
            'summary'                  => ['nullable', 'string', 'max:2000'],
            'standard_reference'       => ['nullable', 'string', 'max:255'],
            'environment_conditions'   => ['nullable', 'string', 'max:1000'],
            'observations'             => ['required', 'string', 'max:5000'],
            'result_status'            => ['required', 'in:pass,fail,revision'],
            'results'                  => ['required', 'array', 'min:1'],
            'results.*.parameter_name' => ['required', 'string', 'max:255'],
            'results.*.measured_value' => ['required', 'numeric'],
            'results.*.expected_value' => ['required', 'string', 'max:255'],
            'results.*.status'         => ['required', 'in:pass,fail,not_applicable'],
            'attachments'              => ['nullable', 'array'],
            'attachments.*'            => ['file', 'max:10240', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,csv,txt'],
        ]);
    }

    /**
     * Normalized Application Execution Form Context Response Pipeline.
     */
    private function response(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message]);
        }

        return back()->with('success', $message);
    }
}