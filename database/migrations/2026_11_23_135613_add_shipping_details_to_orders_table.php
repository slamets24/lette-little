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
        Schema::table('orders', function (Blueprint $table) {
            $table->json('shipping_details')->nullable();
            $table->string('biteship_order_id')->nullable()->unique();
            $table->string('shipping_status')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['biteship_order_id']);
            $table->dropColumn(['shipping_details', 'biteship_order_id', 'shipping_status']);
        });
    }
};
