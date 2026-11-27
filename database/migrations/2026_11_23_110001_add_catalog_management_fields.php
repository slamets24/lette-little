<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table): void {
            $table->foreignId('parent_id')->nullable()->constrained('categories')->restrictOnDelete();
            $table->string('size_chart_path')->nullable();
            $table->softDeletes();
        });
        Schema::table('products', function (Blueprint $table): void {
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->softDeletes();
        });
        Schema::table('orders', function (Blueprint $table): void {
            $table->unsignedInteger('discount_total')->default(0);
            $table->string('promo_name')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', fn (Blueprint $table) => $table->dropColumn(['discount_total', 'promo_name']));
        Schema::table('products', fn (Blueprint $table) => $table->dropColumn(['discount_percent', 'deleted_at']));
        Schema::table('categories', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('parent_id');
            $table->dropColumn(['size_chart_path', 'deleted_at']);
        });
    }
};
