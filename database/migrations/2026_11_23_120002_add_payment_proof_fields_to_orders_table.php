<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->string('payment_proof_path')->nullable();
            $table->string('payment_proof_disk', 40)->nullable();
            $table->timestamp('payment_proof_uploaded_at')->nullable();
            $table->text('payment_proof_rejection_reason')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn(['payment_proof_path', 'payment_proof_disk', 'payment_proof_uploaded_at', 'payment_proof_rejection_reason']);
        });
    }
};
