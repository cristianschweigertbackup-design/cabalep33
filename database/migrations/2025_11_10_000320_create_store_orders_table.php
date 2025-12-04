<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_num');
            $table->string('account_name', 50);
            $table->unsignedInteger('cash_spent')->default(0);
            $table->unsignedInteger('cash_bonus_spent')->default(0);
            $table->unsignedInteger('total_price')->default(0);
            $table->string('status', 32)->default('pending');
            $table->string('external_reference', 100)->nullable();
            $table->text('error_message')->nullable();
            $table->json('cart_snapshot')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->index('user_num');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_orders');
    }
};
