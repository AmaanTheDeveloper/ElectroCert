<?php

namespace App\Providers;

use App\Models\TestReport;
use App\Models\TestRequest;
use App\Models\product as Product;
use App\Policies\TestReportPolicy;
use App\Policies\TestRequestPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(TestRequest::class, TestRequestPolicy::class);
        Gate::policy(TestReport::class, TestReportPolicy::class);

        View::composer('admin.sidebar', function ($view) {
            $count = Product::where('status', 'Pending')->count();
            $view->with('pendingProductsCount', $count);
        });
    }
}
