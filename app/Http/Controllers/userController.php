<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Plan;
use App\Models\Product; // Fixed case: lowercase 'product' to capitalized 'Product'
use App\Models\Subscription;
use App\Models\User;
use App\Models\TestReport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UserController extends Controller
{
    // Web home page
    public function home()
    {
        return view('user.home');
    }

    // Service page
    public function services()
    {
        return view('user.services');
    }

    // Plan page db sy active price show
    public function plan()
    {
        $plans = Plan::all();
        return view('user.plan', compact('plans'));
    }

    // Contact us page
    public function contact()
    {
        return view('user.contact');
    }

 // Certificate Verification Page View
    public function verify()
    {
        return view('user.certificate_verif');
    }

    /**
     * Handle Live AJAX Certificate Verification Requests
     */
    public function checkVerification(Request $request)
    {
        // 1. Input check rules
        $request->validate([
            'certificate_number' => 'required|string|max:100'
        ]);

        // 2. Database query to look up the serial context
        $certificate = Certificate::where('certificate_number', $request->certificate_number)->first();

        // 3. Conditional dispatch block (Verified vs Not Verified)
        if ($certificate) {
            return response()->json([
                'success' => true,
                'status'  => 'verified',
                'message' => 'Certificate is Verified ✅',
                'details' => [
                    'number' => $certificate->certificate_number,
                    'status' => ucfirst($certificate->status),
                    'date'   => $certificate->created_at ? $certificate->created_at->format('Y-m-d') : 'N/A'
                ]
            ]);
        }

        // Return failed json flag if record is completely missing
        return response()->json([
            'success' => false,
            'status'  => 'not_verified',
            'message' => 'Certificate Not Verified ❌'
        ], 404);
    }

    // About Us Page
    public function about()
    {
        return view('user.about');
    }

    // REDIRECT USER METHOD Google Auth & Jetstream
    public function redirectUser()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $role = Auth::user()->role;

        return match ($role) {
            'engineer' => redirect()->route('engineer.dashboard'),
            'admin'    => redirect()->route('admin.dashboard'),
            default    => redirect()->route('user.dashboard'),
        };
    }

   // User dashboard method with Live Search Support Included
    public function dashboard(Request $request)
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

       
        // 1. SUBSCRIPTION VALIDATION AND CHECK SYSTEM
       
        $activeSubscription = Subscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->where('ends_at', '>', Carbon::now())
            ->first();

        // Testing bypass status safely managed
       // Sahi Code:
$isPlanValid = !is_null($activeSubscription);

        if (! $activeSubscription && $user->status !== 'pending') {
            $user->update([
                'status' => 'pending',
                'plan_expiry' => null,
            ]);
        }

       
        // 2. USER ANALYTICS COUNTERS (REAL REAL-TIME DATA ONLY)
        // =========================================================================

        $totalProducts = Product::where('user_id', $user->id)->count();
        
        $thisMonthProducts = Product::where('user_id', $user->id)
            ->whereMonth('created_at', Carbon::now()->month)
            ->count();

        $activeTests = Product::where('user_id', $user->id)
            ->where(function ($query) {
                $query->whereIn(DB::raw('LOWER(status)'), ['pending', 'in progress', 'active']);
            })->count();

        $priorityTests = Product::where('user_id', $user->id)
            ->where(function ($query) {
                $query->whereIn(DB::raw('LOWER(status)'), ['pending', 'in progress']);
            })->count();

        $approvedCount = Certificate::where('user_id', $user->id)
            ->where(DB::raw('LOWER(status)'), 'issued')
            ->count();

        $successRate = $totalProducts > 0 ? round(($approvedCount / $totalProducts) * 100) : 0;

        $pendingReviews = Certificate::where('user_id', $user->id)
            ->where(DB::raw('LOWER(status)'), 'draft')
            ->count();

        $dueToday = Certificate::where('user_id', $user->id)
            ->where(DB::raw('LOWER(status)'), 'draft')
            ->whereDate('updated_at', Carbon::today())
            ->count();

        $expiredCount = Certificate::where('user_id', $user->id)
            ->where(function ($q) {
                $q->where(DB::raw('LOWER(status)'), 'revoked')
                    ->orWhere('expires_at', '<', Carbon::now());
            })->count();

        $planModel = $activeSubscription ? Plan::find($activeSubscription->plan_id) : null;
        $planName = $planModel ? $planModel->name : 'Basic Plan';

        $expiryDate = null;
        if ($activeSubscription && $activeSubscription->ends_at) {
            $expiryDate = $activeSubscription->ends_at instanceof Carbon
                ? $activeSubscription->ends_at->format('Y-m-d')
                : Carbon::parse($activeSubscription->ends_at)->format('Y-m-d');
        } else {
            $expiryDate = Carbon::now()->addMonths(8)->format('Y-m-d'); 
        }

        // =========================================================================
        // 3. PROGRESS PIPELINE ARRAYS
        // =========================================================================
        $pipeline = [
            'intake'      => Product::where('user_id', $user->id)->whereRaw('LOWER(status) = ?', ['pending'])->count(),
            'lab_testing' => Product::where('user_id', $user->id)->whereRaw('LOWER(status) = ?', ['in progress'])->count(),
            'qa_review'   => $pendingReviews,
            'approved'    => $approvedCount,
        ];

        // =========================================================================
        // 4. CERTIFICATES & REPORTS RECORDS WITH LIVE SEARCH FIX
        // =========================================================================
        $searchKeyword = $request->input('search');

        // Certificates Search Query
        $myCertificatesQuery = Certificate::with(['engineer'])->where('user_id', $user->id);

        if (! empty($searchKeyword)) {
            $myCertificatesQuery->where(function ($query) use ($searchKeyword) {
                $query->where('certificate_number', 'LIKE', "%{$searchKeyword}%")
                      ->orWhere('remarks', 'LIKE', "%{$searchKeyword}%")
                      ->orWhere('status', 'LIKE', "%{$searchKeyword}%");
            });
        }
        $myCertificates = $myCertificatesQuery->latest()->get();

        // Reports Search Query - UPDATED with Search Keyword support
        $myReports = TestReport::whereHas('testRequest', function ($query) use ($user, $searchKeyword) {
            $query->where('user_id', $user->id);
            if (!empty($searchKeyword)) {
                // Adjust 'product_name' if your column name is different in test_requests table
                $query->where('product_name', 'LIKE', "%{$searchKeyword}%");
            }
        })->latest()->take(5)->get();

        return view('user.dashboard', compact(
            'isPlanValid', 'myCertificates', 'pipeline', 'searchKeyword',
            'totalProducts', 'thisMonthProducts', 'activeTests', 'priorityTests',
            'approvedCount', 'successRate', 'pendingReviews', 'dueToday',
            'expiredCount', 'planName', 'expiryDate', 'myReports'
        ));
    }

    // User Certificates Separate Route
    public function userCertificates()
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        $myCertificates = Certificate::with(['engineer'])
            ->where('user_id', $user->id)
            ->where('is_sent_to_user', true)
            ->latest()
            ->paginate(10); 

        return view('user.certificates.index', compact('myCertificates'));
    }

    // Admin Dashboard Route Method
    public function adminDashboard()
    {
        // 1. Total Samples / Certificates
        $totalSamples = Certificate::count();

        // Percentage Growth for Samples (Current Month vs Last Month)
        $thisMonthSamples = Certificate::whereMonth('created_at', Carbon::now()->month)->count();
        $lastMonthSamples = Certificate::whereMonth('created_at', Carbon::now()->subMonth()->month)->count();
        $samplesGrowth = $lastMonthSamples > 0 ? (($thisMonthSamples - $lastMonthSamples) / $lastMonthSamples) * 100 : 0;

        // 2. Pending Tests & Due Today
        $pendingTests = Certificate::where('status', 'draft')->count();
        $dueToday = Certificate::where('status', 'draft')->whereDate('updated_at', Carbon::today())->count();

        // 3. Completed Certificates & Growth this week
        $completedCertificates = Certificate::where('status', 'issued')->count();
        $thisWeekCompleted = Certificate::where('status', 'issued')->where('updated_at', '>=', Carbon::now()->startOfWeek())->count();

        // 4. Total Clients
        $totalUsers = User::where('role', 'user')->count();
        $newUsersThisMonth = User::where('role', 'user')->whereMonth('created_at', Carbon::now()->month)->count();

        // 5. Today's Requests vs Yesterday
        $todayRequests = Certificate::whereDate('created_at', Carbon::today())->count();
        $yesterdayRequests = Certificate::whereDate('created_at', Carbon::yesterday())->count();
        $requestsDiff = $todayRequests - $yesterdayRequests;

        // =========================================================================
        // CHARTS DATA LOGIC
        // =========================================================================

        // CHART 1: Activity Trend (Last 14 Days)
        $activityData = Certificate::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->where('created_at', '>=', Carbon::now()->subDays(14))
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        $trendLabels = $activityData->pluck('date')->map(fn ($d) => Carbon::parse($d)->format('M d'))->toArray();
        $trendValues = $activityData->pluck('count')->toArray();

        // CHART 2: Test Status Pipeline
        $statusCounts = [
            'queued'   => Product::where('status', 'Pending')->count(),
            'testing'  => Product::where('status', 'In Progress')->count(),
            'review'   => Certificate::where('status', 'draft')->count(),
            'approved' => Certificate::where('status', 'issued')->count(),
            'rejected' => Certificate::where('status', 'revoked')->count(),
        ];

        // CHART 3: Sample Distribution
        if (Schema::hasColumn('products', 'category')) {
            $categories = Product::select('category as name', DB::raw('count(*) as count'))
                ->groupBy('category')
                ->get();
        } else {
            $categories = collect([
                (object) ['name' => 'Structural Material', 'count' => Product::where('status', 'Approved')->count()],
                (object) ['name' => 'Chemical Testing', 'count' => Product::where('status', 'Pending')->count()],
                (object) ['name' => 'Industrial Equipment', 'count' => Product::where('status', 'In Progress')->count()],
            ]);
        }

        $categoryLabels = $categories->pluck('name')->toArray();
        $categoryCounts = $categories->pluck('count')->toArray();
        $totalCategoryCount = array_sum($categoryCounts);

        return view('admin.dashboard', compact(
            'totalSamples', 'samplesGrowth',
            'pendingTests', 'dueToday',
            'completedCertificates', 'thisWeekCompleted',
            'totalUsers', 'newUsersThisMonth',
            'todayRequests', 'requestsDiff',
            'trendLabels', 'trendValues',
            'statusCounts',
            'categoryLabels', 'categoryCounts', 'totalCategoryCount'
        ));
    }

    /**
     * Dedicated Reports Page View for Electrocet
     */
public function search(Request $request)
{
    $query = $request->get('q');
    
    // Database se data lao
  // UserContoller.php mein ye change karo
$products = Product::where('user_id', auth()->id())
    ->where('name', 'LIKE', "%{$query}%") // 'product_name' ki jagah 'name' kar do
    ->get();


// To this:
return view('user.search_results', compact('products', 'query'));
}

  
    public function userReports()

    {

        $user = Auth::user();

       

        if (! $user) {

            return redirect()->route('login');

        }



        $myReports = TestReport::whereHas('testRequest', function ($query) use ($user) {

                $query->where('user_id', $user->id);

            })

            ->latest()

            ->paginate(10);



        return view('user.reports', compact('myReports'));

    }    

}
