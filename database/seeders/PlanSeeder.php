<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Seed subscription plans.
     *
     * IDs match hardcoded plan links in resources/views/user/plan.blade.php:
     * 1 = Basic, 2 = Enterprise, 3 = Pro
     */
    public function run(): void
    {
        $plans = [
            [
                'id' => 1,
                'name' => 'Basic',
                'price' => 350.00,
                'duration_days' => 30,
                'device_limit' => 50,
                'description' => 'Starter monthly plan with standard dashboard access, 50 device testing limit, and digital certificate downloads.',
            ],
            [
                'id' => 2,
                'name' => 'Enterprise',
                'price' => 1200.00,
                'duration_days' => 30,
                'device_limit' => 0,
                'description' => 'Industrial monthly plan with unlimited testing capacity, white-label portal, and ISO 17025 compliance suite.',
            ],
            [
                'id' => 3,
                'name' => 'Pro',
                'price' => 700.00,
                'duration_days' => 30,
                'device_limit' => 500,
                'description' => 'Advanced monthly plan with analytics dashboard, GPS device tracking, and priority email support.',
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(
                ['id' => $plan['id']],
                $plan
            );
        }
    }
}
