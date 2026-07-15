<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\product as Product;
use App\Models\Certificate; 
use App\Models\TestReport;
use App\Services\EngineerWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class adminController extends Controller
{
    /**
     * DYNAMIC ADMIN DASHBOARD METHOD
     */
    public function adminDashboard(Request $request)
    {
        // =========================================================================
        // 📊 REVENUE & UTILITY EXPORT SYSTEM
        // =========================================================================
        if ($request->has('export') && $request->get('export') == 'csv') {
            $fileName = 'Lab-Automation-Report-' . date('Y-m-d') . '.csv';
            $samples = \App\Models\product::all();
            session()->flash('download_triggered', true);

            $headers = [
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$fileName",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];
            $columns = ['ID', 'Status', 'Registered At'];
            $callback = function() use($samples, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
                foreach ($samples as $sample) {
                    fputcsv($file, [$sample->id, $sample->status, $sample->created_at]);
                }
                fclose($file);
            };
            return response()->stream($callback, 200, $headers);
        }
        
        // =========================================================================
        // 🔎 LARAVEL SEARCH QUERY FILTER ENGINE
        // =========================================================================
        $searchResults = collect();
        
        if ($request->has('search') && !empty($request->get('search'))) {
            $keyword = $request->get('search');

            // 1. Users Table Search
            $users = \App\Models\User::where('role', 'user')
                ->where(function($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%")
                      ->orWhere('email', 'like', "%{$keyword}%");
                })->take(5)->get();
                
            foreach($users as $u) {
                $searchResults->push([
                    'title' => $u->name,
                    'meta'  => '👥 Client Account (' . $u->email . ')',
                    'url'   => route('admin.dashboard.users') . '?search=' . urlencode($u->name)
                ]);
            }

            // 2. Certificates Table Search
            $certificates = \App\Models\Certificate::where('certificate_number', 'like', "%{$keyword}%")
                ->orWhere('id', $keyword) 
                ->take(5)->get();
                
            foreach($certificates as $c) {
                $searchResults->push([
                    'title' => $c->certificate_number,
                    'meta'  => '📜 Issued Certificate Document',
                    'url'   => route('admin.certificates.show', $c->id)
                ]);
            }

            // 3. Products/Samples Table Search 
            $products = \App\Models\product::where('id', $keyword) 
                ->orWhere('status', 'like', "%{$keyword}%")
                ->orWhere('id', 'like', "%{$keyword}%") 
                ->take(5)->get();
                
            foreach($products as $p) {
                $searchResults->push([
                    'title' => 'Sample Reference #' . $p->id,
                    'meta'  => '📦 Pipeline Workflow Status: ' . ($p->status ?? 'Pending'),
                    'url'   => route('admin.products.review')
                ]);
            }
        }

        // =========================================================================
        // 📈 1. TOP CARDS METRICS LOGIC
        // =========================================================================
        $totalSamples = \App\Models\product::count();
        $thisMonthSamples = \App\Models\product::whereMonth('created_at', \Carbon\Carbon::now()->month)->count();
        $lastMonthSamples = \App\Models\product::whereMonth('created_at', \Carbon\Carbon::now()->subMonth()->month)->count();
        $samplesGrowth = $lastMonthSamples > 0 ? (($thisMonthSamples - $lastMonthSamples) / $lastMonthSamples) * 100 : 0;

        $pendingTests = \App\Models\product::where('status', 'Pending')->count();
        $dueToday = \App\Models\product::where('status', 'Pending')->whereDate('updated_at', \Carbon\Carbon::today())->count();

        $completedCertificates = \App\Models\Certificate::where('status', 'issued')->count();
        $thisWeekCompleted = \App\Models\Certificate::where('status', 'issued')->where('updated_at', '>=', \Carbon\Carbon::now()->startOfWeek())->count();

        $totalUsers = User::where('role', 'user')->count();
        $newUsersThisMonth = User::where('role', 'user')->whereMonth('created_at', \Carbon\Carbon::now()->month)->count();

        $todayRequests = \App\Models\product::whereDate('created_at', \Carbon\Carbon::today())->count();
        $yesterdayRequests = \App\Models\product::whereDate('created_at', \Carbon\Carbon::yesterday())->count();
        $requestsDiff = $todayRequests - $yesterdayRequests;

        // =========================================================================
        // 📦 2. PIPELINE PROGRESS TRACKER METRICS
        // =========================================================================
        $pipeline = [
            'intake'      => \App\Models\product::count(),
            'lab_testing' => \App\Models\product::where('status', 'In Progress')->count(),
            'qa_review'   => \App\Models\Certificate::where('status', 'draft')->count(), 
            'issuance'    => \App\Models\Certificate::where('status', 'issued')->count(), 
        ];
        $totalPipeline = array_sum($pipeline) > 0 ? array_sum($pipeline) : 1;

        // =========================================================================
        // 🔔 3. REAL-TIME LIVE DYNAMIC ALERTS FEED ENGINE
        // =========================================================================
        $alertsFeed = collect();

        $latestSamples = \App\Models\product::with('user')->latest()->take(2)->get();
        foreach ($latestSamples as $sample) {
            $alertsFeed->push([
                'title' => 'New Sample intake registered',
                'meta'  => 'Client: ' . ($sample->user->name ?? 'Direct Request') . ' · Status: ' . $sample->status,
                'time'  => $sample->created_at->diffForHumans(),
                'type'  => $sample->status == 'Pending' ? 'critical' : 'warning'
            ]);
        }

        $reviewCert = \App\Models\Certificate::where('status', 'draft')->latest()->first();
        if ($reviewCert) {
            $alertsFeed->push([
                'title' => 'Certificate batch #' . $reviewCert->certificate_number . ' ready',
                'meta'  => 'QA review sign-off pending',
                'time'  => $reviewCert->created_at->diffForHumans(),
                'type'  => 'info'
            ]);
        }

        $latestUser = User::latest()->first();
        if ($latestUser) {
            $alertsFeed->push([
                'title' => 'New profile account created',
                'meta'  => $latestUser->name . ' · Role: ' . ucfirst($latestUser->role),
                'time'  => $latestUser->created_at->diffForHumans(),
                'type'  => 'standard'
            ]);
        }

        if ($alertsFeed->isEmpty()) {
            $alertsFeed = collect([
                ['title' => 'System Terminal Online', 'meta' => 'All databases synced securely', 'time' => 'Just now', 'type' => 'info'],
                ['title' => 'SLA Monitor Engaged', 'meta' => 'Automated priority queues running', 'time' => '10 min ago', 'type' => 'standard']
            ]);
        }

        $activeAlertsCount = $alertsFeed->count();

        // =========================================================================
        // 📅 4. REAL-TIME TODAY'S WORKFLOW TIMELINE LOGS
        // =========================================================================
        $todaySchedule = collect();

        $recentOperations = \App\Models\Certificate::with('user')
            ->latest('updated_at')
            ->take(4)
            ->get();

        foreach ($recentOperations as $op) {
            $timeString = $op->updated_at->format('H:i');
            $statusLabel = strtolower($op->status) == 'issued' ? 'Certificate Dispatched' : 'Draft Generation Log';
            
            $todaySchedule->push([
                'time'  => $timeString,
                'title' => $statusLabel . ' [#' . $op->certificate_number . ']',
                'meta'  => 'Client Account: ' . ($op->user->name ?? 'System System')
            ]);
        }

        if ($todaySchedule->isEmpty()) {
            $todaySchedule = collect([
                ['time' => '09:00', 'title' => 'Laboratory Equipment Calibration Run', 'meta' => 'Automated Sync Lane A'],
                ['time' => '11:30', 'title' => 'ISO Standard Verification Review', 'meta' => 'Admin Panel Console Area'],
                ['time' => '14:00', 'title' => 'System Audit & Logs Compilation', 'meta' => 'Automated Backup Database']
            ]);
        }

        return view('admin.dashboard', compact(
            'totalSamples', 'samplesGrowth', 'pendingTests', 'dueToday',
            'completedCertificates', 'thisWeekCompleted', 'totalUsers', 'newUsersThisMonth',
            'todayRequests', 'requestsDiff', 'pipeline', 'totalPipeline',
            'activeAlertsCount', 'alertsFeed', 'todaySchedule', 'searchResults'
        ));
    }

    /**
     * EXISTED USER CRUDS & MANAGEMENT METHODS
     */
    public function usersData()
    {
        $totalUsers = \App\Models\User::count();
        $newUsersThisMonth = \App\Models\User::whereMonth('created_at', \Carbon\Carbon::now()->month)->count();
        $users = \App\Models\User::latest()->paginate(5);

        return view('admin.users.fetch', compact('users', 'totalUsers', 'newUsersThisMonth'));
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update($request->all());

        return redirect()->route('admin.dashboard.users')->with('success', 'User updated successfully.');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.dashboard.users')->with('success', 'User deleted successfully.');
    }

    public function reviewProducts()
    {
        $products = Product::with(['user', 'engineer', 'testRequest.assignment'])
                           ->latest()
                           ->get();

        $engineers = User::where('role', 'engineer')->get();
        $pendingProductsCount = Product::where('status', 'Pending')->count();

        return view('admin.products.review', compact('products', 'engineers', 'pendingProductsCount'));
    }

    public function assignEngineer(Request $request, $id, EngineerWorkflowService $workflow)
    {
        $request->validate([
            'engineer_id' => [
                'required',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'engineer')),
            ],
        ]);

        $product = Product::with('user')->findOrFail($id);

        DB::transaction(function () use ($workflow, $product, $request): void {
            $workflow->createAssignmentFromProduct(
                $product,
                (int) $request->integer('engineer_id'),
                Auth::id()
            );
        });

        return redirect()->back()->with('success', 'Product assigned to engineer successfully.');
    }

    /**
     * NEW METHOD: REJECT REPORT AND SEND FOR REVISION 🚀
     * (Updates the tracking states so the engineer receives the revision request)
     */
    public function rejectOrReturnRevision(Request $request, $report_id)
    {
        $request->validate([
            'admin_comment' => ['nullable', 'string', 'max:2000']
        ]);

        // Fetch target tracking metrics records
        $report = TestReport::with(['testRequest.assignment', 'testRequest.product'])
            ->findOrFail($report_id);

        DB::transaction(function () use ($request, $report): void {
            // 1. Shift report status matrix to target revision state
            $report->update([
                'status' => 'revision_required',
                'admin_comment' => $request->get('admin_comment') ?? 'Administrative revision request.'
            ]);

            // 2. Revert cascade levels on operational components
            if ($report->testRequest) {
                $report->testRequest->update([
                    'status' => 'revision_required',
                    'engineer_result_status' => 'revision'
                ]);

                if ($report->testRequest->assignment) {
                    $report->testRequest->assignment->update([
                        'status' => 'revision_required'
                    ]);
                }

                if ($report->testRequest->product) {
                    $report->testRequest->product->update([
                        'status' => 'Revision Required'
                    ]);
                }
            }
        });

        return redirect()->back()->with('success', 'Laboratory report bounced back to engineer workstation queue.');
    }
}