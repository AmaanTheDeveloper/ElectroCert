<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();

            $table->string('certificate_number')->unique();   // COA-202506-0001
            $table->foreignId('test_request_id')->constrained('test_requests')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained();      // client/patient
            $table->foreignId('engineer_id')->constrained('users');
            $table->foreignId('admin_id')->constrained('users');

            $table->enum('status', ['draft', 'issued', 'revoked'])->default('draft');

            $table->timestamp('issued_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->string('pdf_path')->nullable();
            $table->text('remarks')->nullable();
            $table->json('metadata')->nullable();             // test parameters, results etc.

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'issued_at']);
            $table->index('test_request_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};