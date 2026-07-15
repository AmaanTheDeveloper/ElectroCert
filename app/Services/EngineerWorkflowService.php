<?php

namespace App\Services;

use App\Models\Attachment;
use App\Models\TestAssignment;
use App\Models\TestReport;
use App\Models\TestRequest;
use App\Models\TestResult;
use App\Models\product as Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;

class EngineerWorkflowService
{
    public function __construct(private readonly ActivityLogger $activityLogger)
    {
    }

    public function createAssignmentFromProduct(Product $product, int $engineerId, ?int $adminId): TestAssignment
    {
        $product->forceFill([
            'engineer_id' => $engineerId,
            'status' => 'Assigned',
        ])->save();

        $testRequest = TestRequest::updateOrCreate(
            ['product_id' => $product->id],
            [
                'user_id' => $product->user_id,
                'assigned_engineer_id' => $engineerId,
                'admin_id' => $adminId,
                'status' => 'assigned',
                'priority' => 'normal',
                'engineer_result_status' => 'draft',
                'product_name' => $product->name,
                'product_details' => collect([
                    'Category: '.$product->category,
                    'Model: '.$product->model_number,
                    'Manufacturer: '.$product->manufacturer,
                ])->implode("\n"),
                'test_name' => $product->name,
                'sample_id' => $product->product_id,
                'test_parameters' => [
                    'category' => $product->category,
                    'model_number' => $product->model_number,
                    'manufacturer' => $product->manufacturer,
                ],
            ],
        );

        $assignment = TestAssignment::updateOrCreate(
            ['test_request_id' => $testRequest->id],
            [
                'engineer_id' => $engineerId,
                'assigned_by' => $adminId,
                'status' => 'assigned',
                'assigned_at' => now(),
            ],
        );

        $this->activityLogger->log(
            $engineerId,
            'Test Assigned',
            "{$product->name} ({$product->product_id}) was assigned for testing."
        );

        return $assignment;
    }

    public function ensureDraftReport(TestRequest $testRequest, int $engineerId): TestReport
    {
        return TestReport::firstOrCreate(
            ['test_request_id' => $testRequest->id],
            [
                'engineer_id' => $engineerId,
                'status' => 'draft',
                'result_status' => 'revision',
                'report_data' => [],
            ],
        );
    }

    public function filteredResults(array $results): array
    {
        return collect($results)
            ->map(fn (array $row) => [
                'parameter_name' => trim((string) ($row['parameter_name'] ?? '')),
                'measured_value' => trim((string) ($row['measured_value'] ?? '')),
                'expected_value' => trim((string) ($row['expected_value'] ?? '')),
                'status' => trim((string) ($row['status'] ?? 'pass')) ?: 'pass',
            ])
            ->filter(fn (array $row) => $row['parameter_name'] !== '' || $row['measured_value'] !== '' || $row['expected_value'] !== '')
            ->values()
            ->all();
    }

    public function replaceResults(TestReport $report, array $results): void
    {
        $report->testResults()->delete();

        foreach ($results as $result) {
            $report->testResults()->create($result);
        }
    }

    /**
     * @param  array<int, UploadedFile|null>  $files
     */
    public function storeAttachments(TestReport $report, array $files): void
    {
        foreach ($files as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $mimeType = $file->getMimeType() ?: 'application/octet-stream';

            Attachment::create([
                'test_report_id' => $report->id,
                'file_path' => $file->store('test-reports', 'public'),
                'type' => str_starts_with($mimeType, 'image/') ? 'image' : 'document',
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $mimeType,
                'size' => $file->getSize(),
            ]);
        }
    }

    public function reportData(array $validated, array $results): array
    {
        return [
            'summary' => $validated['summary'] ?? null,
            'standard_reference' => $validated['standard_reference'] ?? null,
            'environment_conditions' => $validated['environment_conditions'] ?? null,
            'results' => $results,
            'updated_at' => now()->toIso8601String(),
        ];
    }

    public function submit(TestReport $report, bool $isRevision = false): void
    {
        $report->forceFill([
            'status' => 'submitted',
            'submitted_at' => now(),
        ])->save();

        $results = $this->resultPayload($report->refresh()->testResults);

        $report->testRequest()->update([
            'assigned_engineer_id' => $report->engineer_id,
            'status' => 'completed_pending_review',
            'engineer_result_status' => 'submitted',
            'engineer_results' => [
                'report_id' => $report->id,
                'result_status' => $report->result_status,
                'observations' => $report->observations,
                'report_data' => $report->report_data,
                'results' => $results,
                'submitted_at' => now()->toIso8601String(),
                'revision_resubmission' => $isRevision,
            ],
        ]);

        $report->testRequest->assignment?->update(['status' => 'completed']);
        $report->testRequest->product?->update(['status' => 'Under Review']);
    }

    private function resultPayload(Collection $results): array
    {
        return $results
            ->map(fn (TestResult $result) => [
                'parameter_name' => $result->parameter_name,
                'measured_value' => $result->measured_value,
                'expected_value' => $result->expected_value,
                'status' => $result->status,
            ])
            ->values()
            ->all();
    }
}
