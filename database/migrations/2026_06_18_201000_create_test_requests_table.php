<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();

            // Client/patient who created the test request
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Engineer assigned by admin
            $table->foreignId('assigned_engineer_id')->nullable()->constrained('users')->nullOnDelete();

            // Admin who approved/rejected (optional until workflow runs)
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();

            // Workflow status for the test request itself
            // (names aligned with existing controller/service checks)
            $table->string('status')->default('pending'); // pending, assigned, in_progress, completed_pending_review, approved, rejected, revision_required

            // Engineer-side result status used by Admin\CertificateController
            $table->string('engineer_result_status')->default('draft'); // draft, submitted

            $table->json('engineer_results')->nullable();    // structured test results
            $table->json('test_parameters')->nullable();     // input parameters

            $table->string('product_name')->nullable();
            $table->text('product_details')->nullable();
            $table->string('test_name')->nullable();
            $table->string('sample_id')->nullable();
            $table->string('priority')->default('normal');

            $table->timestamp('approved_at')->nullable();

            $table->timestamps();

            $table->index(['assigned_engineer_id', 'status']);
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_requests');
    }
};
