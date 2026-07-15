<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('test_assignments')) {
            Schema::create('test_assignments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('test_request_id')->unique()->constrained('test_requests')->cascadeOnDelete();
                $table->foreignId('engineer_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('status')->default('assigned'); // assigned, in_progress, completed, revision_required
                $table->timestamp('assigned_at')->nullable();
                $table->timestamps();

                $table->index(['engineer_id', 'status']);
            });
        }

        if (! Schema::hasTable('test_reports')) {
            Schema::create('test_reports', function (Blueprint $table) {
                $table->id();
                $table->foreignId('test_request_id')->unique()->constrained('test_requests')->cascadeOnDelete();
                $table->foreignId('engineer_id')->constrained('users')->cascadeOnDelete();
                $table->json('report_data')->nullable();
                $table->text('observations')->nullable();
                $table->string('result_status')->default('revision'); // pass, fail, revision
                $table->string('status')->default('draft'); // draft, submitted, revision_required, approved, rejected
                $table->timestamp('submitted_at')->nullable();
                $table->timestamps();

                $table->index(['engineer_id', 'status']);
            });
        }

        if (! Schema::hasTable('test_results')) {
            Schema::create('test_results', function (Blueprint $table) {
                $table->id();
                $table->foreignId('test_report_id')->constrained('test_reports')->cascadeOnDelete();
                $table->string('parameter_name');
                $table->string('measured_value');
                $table->string('expected_value');
                $table->string('status');
                $table->timestamps();

                $table->index(['test_report_id', 'status']);
            });
        }

        if (! Schema::hasTable('attachments')) {
            Schema::create('attachments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('test_report_id')->constrained('test_reports')->cascadeOnDelete();
                $table->string('file_path');
                $table->string('type'); // image, document
                $table->string('original_name')->nullable();
                $table->string('mime_type')->nullable();
                $table->unsignedBigInteger('size')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('action');
                $table->text('description');
                $table->timestamp('created_at')->useCurrent();

                $table->index(['user_id', 'created_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('attachments');
        Schema::dropIfExists('test_results');
        Schema::dropIfExists('test_reports');
        Schema::dropIfExists('test_assignments');
    }
};
