<?php

namespace App\Http\Controllers\Engineer;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\TestAssignment;
use App\Models\TestReport;
use Illuminate\Http\Request;

class EngineerDashboardController extends Controller
{
    public function index(Request $request)
    {
        $engineerId = $request->user()->id;
        $search = $request->input('search');

        // Counters Optimization Map
        $stats = [
            'assigned_tests'    => TestAssignment::where('engineer_id', $engineerId)->count(),
            'in_progress_tests' => TestAssignment::where('engineer_id', $engineerId)->where('status', 'in_progress')->count(),
            'completed_tests'   => TestAssignment::where('engineer_id', $engineerId)->where('status', 'completed')->count(),
            'revision_requests' => TestAssignment::where('engineer_id', $engineerId)->where('status', 'revision_required')->count(),
            'draft_reports'     => TestReport::where('engineer_id', $engineerId)->where('status', 'draft')->count(),
            'submitted_reports' => TestReport::where('engineer_id', $engineerId)->where('status', 'submitted')->count(),
        ];

        // 1. Base Query Building for Assignments
        $assignmentsQuery = TestAssignment::with(['testRequest.user', 'testRequest.report'])
            ->where('engineer_id', $engineerId);

        // 2. Base Query Building for Revision Reports
        $revisionReportsQuery = TestReport::with(['testRequest.user']) 
            ->where('engineer_id', $engineerId)
            ->where('status', 'revision_required');

        // 🎯 PERFECT FILTER LOGIC: Added 'product_name' from your migration
        if (!empty($search)) {
            $searchTerm = '%' . $search . '%';

            $assignmentsQuery->whereHas('testRequest', function ($q) use ($searchTerm) {
                // Ab ye 'product_name', 'sample_id', aur customer 'name' teeno pe perfectly search karega
                $q->where('product_name', 'like', $searchTerm)
                  ->orWhere('sample_id', 'like', $searchTerm)
                  ->orWhereHas('user', function ($u) use ($searchTerm) {
                      $u->where('name', 'like', $searchTerm);
                  });
            });

            $revisionReportsQuery->whereHas('testRequest', function ($q) use ($searchTerm) {
                // Same perfect logic for revision reports
                $q->where('product_name', 'like', $searchTerm)
                  ->orWhere('sample_id', 'like', $searchTerm)
                  ->orWhereHas('user', function ($u) use ($searchTerm) {
                      $u->where('name', 'like', $searchTerm);
                  });
            });
        }

        // Fetch Final Datasets
        $assignments = $assignmentsQuery->latest('assigned_at')->latest()->take(10)->get();
        $revisionReports = $revisionReportsQuery->get();

        // System Activity Logs
        $activityLogs = ActivityLog::where('user_id', $engineerId)
            ->latest('created_at')
            ->take(10)
            ->get();

        return view('engineer.dashboard', compact('stats', 'assignments', 'revisionReports', 'activityLogs', 'search'));
    }
}