<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('engineer_id')->nullable()->constrained('users')->onDelete('set null');

            $table->string('product_id')->unique(); // EC-2026-XXXX type unique ID
            $table->string('name');
            $table->string('category');
            $table->string('model_number');
            $table->string('manufacturer');
            $table->string('document_path')->nullable(); // PDF path storage
            $table->string('status')->default('Pending'); // Pending, Active, Completed
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
