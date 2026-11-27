<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collections', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('subtitle')->nullable();
            $table->string('banner_image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['is_active', 'sort_order']);
        });
        Schema::create('collection_product', function (Blueprint $table): void {
            $table->foreignId('collection_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->primary(['collection_id', 'product_id']);
        });
        Schema::create('promos', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('type', 20);
            $table->boolean('is_active')->default(true);
            $table->string('scope', 20)->default('all');
            $table->unsignedInteger('buy_qty')->nullable();
            $table->unsignedInteger('free_qty')->nullable();
            $table->string('free_pick', 20)->default('cheapest');
            $table->unsignedInteger('min_unit_price')->nullable();
            $table->unsignedInteger('package_price')->nullable();
            $table->json('target_ids')->nullable();
            $table->json('components')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['is_active', 'type']);
        });
        Schema::create('event_promos', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->boolean('is_active')->default(true);
            $table->string('schedule_mode', 20)->default('always');
            $table->unsignedTinyInteger('weekday')->nullable();
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();
            $table->boolean('discount_enabled')->default(true);
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->string('discount_scope', 20)->default('all');
            $table->json('selected_product_ids')->nullable();
            $table->boolean('popup_enabled')->default(false);
            $table->string('popup_title')->nullable();
            $table->text('popup_subtitle')->nullable();
            $table->string('popup_cta_text')->nullable();
            $table->string('popup_cta_url')->nullable();
            $table->string('popup_image')->nullable();
            $table->unsignedInteger('popup_version')->default(1);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['is_active', 'schedule_mode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_promos');
        Schema::dropIfExists('promos');
        Schema::dropIfExists('collection_product');
        Schema::dropIfExists('collections');
    }
};
