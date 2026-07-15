<?php

use App\Http\Controllers\Admin\CertificateController as AdminCertificateController;
use App\Http\Controllers\AdminController; // Capitalized namespace alignment fixed
use App\Http\Controllers\Engineer\EngineerDashboardController;
use App\Http\Controllers\Engineer\EngineerTestController;
use App\Http\Controllers\Engineer\RevisionController;
use App\Http\Controllers\Engineer\TestReportController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\testController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;

// ─── PUBLIC ROUTES (User Register/Login Ho Ya Na Ho, Ye Pages Dekh Sakta Hai) ───
Route::get('/', function () {
    return view('user.home');
});
Route::get('/user/home/page', [UserController::class, 'home'])->name('home');
Route::get('/user/services/page', [UserController::class, 'services'])->name('services');
Route::get('/user/plan/page', [UserController::class, 'plan'])->name('plan');
Route::get('/user/about/page', [UserController::class, 'about'])->name('about');
Route::get('/user/contact/page', [UserController::class, 'contact'])->name('contact');

// Live Public Certificate Verification Engine Target Endpoints (Accessible globally)
Route::post('/certificate/verify-status', [UserController::class, 'checkVerification'])->name('certificate.verify.status');


// ─── Main Jetstream / Auth Protected Group (Sirf Logged-In Users Ke Liye) ───
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    
    Route::get('/dashboard', [UserController::class, 'redirectUser'])->name('dashboard');
Route::get('/search', [App\Http\Controllers\UserController::class, 'search'])->name('search.results');    // 🔓 SHARED ROUTES: Admin Aur User Dono Ke Liye
    // =========================================================================
    Route::get('/admin/certificates/{certificate}', [AdminCertificateController::class, 'show'])->name('admin.certificates.show');
    Route::get('/admin/certificates/{certificate}/download', [AdminCertificateController::class, 'download'])->name('admin.certificates.download');

    // 1. User Protected Routes (Sirf authenticated 'user' role ke liye)
    Route::middleware('role:user')->group(function () {
        Route::get('/user/dashboard/view', [UserController::class, 'dashboard'])->name('user.dashboard');
        Route::get('/user/verification/page', [UserController::class, 'verify'])->name('verify');
        Route::get('/user/reports/page', [UserController::class, 'userReports'])->name('user.reports');
        Route::get('/user/reports/{id}/download', [ProductController::class, 'downloadReport'])->name('user.reports.download');

        // Naya User Certificate View Route
        Route::get('/user/my-certificates', [UserController::class, 'userCertificates'])->name('user.certificates');
    });

    // 2. Admin Main Panel Routes
    Route::middleware('role:admin')->group(function () {
        
        Route::get('/admin/dashboard', [AdminController::class, 'adminDashboard'])->name('admin.dashboard');
        Route::get('/admin/dashboard/users', [AdminController::class, 'usersData'])->name('admin.dashboard.users');
        Route::get('/admin/users/{id}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
        Route::post('/admin/users/{id}/update', [AdminController::class, 'updateUser'])->name('admin.users.update');
        Route::get('/admin/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
        Route::get('/admin/products/review', [AdminController::class, 'reviewProducts'])->name('admin.products.review');
        Route::post('/admin/products/{id}/assign-engineer', [AdminController::class, 'assignEngineer'])->name('admin.products.assign_engineer');
        Route::get('/admin/test-results', [testController::class, 'index'])->name('admin.test-results.index');
        Route::post('/admin/reports/{report_id}/reject', [adminController::class, 'rejectOrReturnRevision'])->name('admin.reports.reject');

        // Direct Routes For Send & Destroy
        Route::post('/admin/certificates/{id}/send', [AdminCertificateController::class, 'sendToUser'])->name('admin.certificates.send');
        Route::delete('/admin/certificates/{id}/destroy', [AdminCertificateController::class, 'destroy'])->name('admin.certificates.destroy');

        // Fixed/Clean Group Routing
        Route::prefix('admin')->name('admin.')->group(function () {
            
            Route::delete('/products/review/{id}/delete', [testController::class, 'delete'])->name('products.review.delete');

            // Sub-prefix nested configuration mapping
            Route::prefix('certificates')->name('certificates.')->group(function () {
                Route::get('/', [AdminCertificateController::class, 'index'])->name('index');
                Route::post('/{certificate}/revoke', [AdminCertificateController::class, 'revoke'])->name('revoke');
                Route::post('/{certificate}/regenerate', [AdminCertificateController::class, 'regenerate'])->name('regenerate');
            });

            Route::post('/test-requests/{testRequest}/approve', [AdminCertificateController::class, 'approve'])->name('test-requests.approve');
            Route::post('/test-reports/{report}/request-revision', [AdminCertificateController::class, 'requestRevision'])->name('test-reports.request-revision');
            Route::post('/test-reports/{report}/reject', [AdminCertificateController::class, 'rejectReport'])->name('test-reports.reject');
        });
    });


   // =========================================================================
// 🧪 3. ENGINEER PROTECTED ROUTES WORKSPACE
// =========================================================================
Route::prefix('engineer')->name('engineer.')->middleware('engineer')->group(function () {
    
    // Dashboard & Live Queue Systems
    Route::get('/dashboard', [EngineerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/assigned-tests', [EngineerTestController::class, 'assignedTests'])->name('assigned-tests');
    
    // Core Testing Laboratory Engine Workflows
    Route::get('/test/{id}', [EngineerTestController::class, 'showTest'])->name('tests.show');
    Route::post('/test/start/{id}', [EngineerTestController::class, 'startTest'])->name('tests.start');
    Route::post('/test/update', [EngineerTestController::class, 'updateTestData'])->name('tests.update-data');
    Route::post('/test/observations', [EngineerTestController::class, 'uploadObservations'])->name('tests.observations');
    
    // Fresh Test Report Pipeline Architecture 
    Route::get('/report/create/{test_id}', [TestReportController::class, 'createReport'])->name('reports.create');
    Route::post('/report/save', [TestReportController::class, 'saveDraft'])->name('reports.save');
    Route::post('/report/submit', [TestReportController::class, 'submitReport'])->name('reports.submit');
    
    // 🛠️ REVISION SYSTEMS INTEGRITY ROUTES (COMPLETELY FIXED & ALIGNED 🚀)
    Route::get('/revisions', [RevisionController::class, 'revisionList'])->name('revisions.index');
    Route::post('/revision/save', [RevisionController::class, 'saveRevisionDraft'])->name('revisions.save');
    Route::post('/revision/resubmit', [RevisionController::class, 'resubmitRevision'])->name('revisions.resubmit');
    
    // Legacy Backup Core Fallback Endpoints (If required by any old links)
    Route::get('/tests/{id}/report', [ProductController::class, 'createReport'])->name('report.create');
    Route::post('/tests/{id}/report', [ProductController::class, 'storeReport'])->name('report.store');
});


    Route::get('/subscribe/plan/{plan_id}', [SubscriptionController::class, 'showPaymentForm'])->name('subscribe.form');
    Route::post('/subscribe/payment/process', [SubscriptionController::class, 'processPayment'])->name('subscribe.process');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
});

// Page ko load karne ka route (agar pehle se bana hai toh theek hai)
Route::get('/contact', function () {
    return view('user.contact'); // Apni blade file ka sahi name dena yahan
})->name('inquiry.index');

// Form submit karne ka POST route
Route::post('/contact/store', [InquiryController::class, 'store'])->name('inquiry.store');

// ─── Socialite Google Auth Routes ───────────────────────────────────────────
Route::get('/auth/google', function () {
    return Socialite::driver('google')->redirect();
})->name('googlelogin');

Route::get('/auth/google/callback', function () {
    $googleUser = Socialite::driver('google')->stateless()->user();
    $user = User::updateOrCreate(
        ['email' => $googleUser->email],
        [
            'name' => $googleUser->name,
            'password' => bcrypt('dummy123456'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]
    );
    Auth::login($user);
    return redirect()->route('dashboard');
});