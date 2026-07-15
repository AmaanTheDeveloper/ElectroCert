<?php

namespace Database\Seeders;

use App\Models\payment;
use App\Models\Plan;
use App\Models\product;
use App\Models\Subscription;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    /**
     * Seed demo users and related subscription/product records.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@electrocert.com'],
            [
                'name' => 'ElectroCert Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'status' => 'active',
                'role' => 'admin',
                'device_limit' => 0,
                'device_used' => 0,
            ]
        );

        $demoUser = User::updateOrCreate(
            ['email' => 'demo@electrocert.com'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'status' => 'active',
                'role' => 'user',
                'device_limit' => 500,
                'device_used' => 2,
            ]
        );

        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'status' => 'pending',
                'role' => 'user',
                'device_limit' => 0,
                'device_used' => 0,
                'plan_expiry' => null,
            ]
        );

        $proPlan = Plan::find(3);

        if (! $proPlan) {
            return;
        }

        $startsAt = Carbon::now();
        $endsAt = $startsAt->copy()->addDays($proPlan->duration_days);

        $payment = payment::updateOrCreate(
            ['transaction_id' => 'TXN-DEMO0001'],
            [
                'user_id' => $demoUser->id,
                'plan_id' => $proPlan->id,
                'amount' => $proPlan->price,
                'status' => 'success',
            ]
        );

        $subscription = Subscription::updateOrCreate(
            [
                'user_id' => $demoUser->id,
                'payment_id' => $payment->id,
            ],
            [
                'plan_id' => $proPlan->id,
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'status' => 'active',
            ]
        );

        Ticket::updateOrCreate(
            ['ticket_code' => 'TCK-DEMO01'],
            [
                'user_id' => $demoUser->id,
                'payment_id' => $payment->id,
                'plan_id' => $proPlan->id,
                'status' => 'active',
            ]
        );

        $demoUser->update([
            'status' => 'active',
            'plan_expiry' => $subscription->ends_at,
            'device_limit' => $proPlan->device_limit,
        ]);

        $sampleProducts = [
            [
                'product_id' => 'EC-2026-SM01',
                'name' => 'Smart Meter v2.4',
                'category' => 'Industrial Controller',
                'model_number' => 'SM-240-PRO',
                'manufacturer' => 'ElectroCorp Ltd.',
                'status' => 'Active',
            ],
            [
                'product_id' => 'EC-2026-EC02',
                'name' => 'Wireless ECG Monitor',
                'category' => 'Medical Device (Class IIa)',
                'model_number' => 'WM-400-PRO',
                'manufacturer' => 'MediTech Solutions',
                'status' => 'Pending',
            ],
            [
                'product_id' => 'EC-2026-TC03',
                'name' => '5G Base Station Module',
                'category' => 'Telecommunications',
                'model_number' => 'BS-500-5G',
                'manufacturer' => 'SignalWave Industries',
                'status' => 'Approved',
            ],
        ];

        foreach ($sampleProducts as $productData) {
            product::updateOrCreate(
                ['product_id' => $productData['product_id']],
                array_merge($productData, ['user_id' => $demoUser->id])
            );
        }

        unset($admin);
    }
}
