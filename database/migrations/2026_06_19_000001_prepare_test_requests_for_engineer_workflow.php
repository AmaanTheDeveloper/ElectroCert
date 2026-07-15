<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('test_requests')) {
            return;
        }

        Schema::table('test_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('test_requests', 'product_id')) {
                $table->foreignId('product_id')->nullable()->after('id')->constrained('products')->nullOnDelete();
            }

            if (! Schema::hasColumn('test_requests', 'product_name')) {
                $table->string('product_name')->nullable()->after('user_id');
            }

            if (! Schema::hasColumn('test_requests', 'product_details')) {
                $table->text('product_details')->nullable()->after('product_name');
            }

            if (! Schema::hasColumn('test_requests', 'priority')) {
                $table->string('priority')->default('normal')->after('status');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('test_requests')) {
            return;
        }

        Schema::table('test_requests', function (Blueprint $table) {
            if (Schema::hasColumn('test_requests', 'product_id')) {
                $table->dropConstrainedForeignId('product_id');
            }

            $columns = collect(['product_name', 'product_details', 'priority'])
                ->filter(fn (string $column) => Schema::hasColumn('test_requests', $column))
                ->all();

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
