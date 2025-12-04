<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_order_id')
                ->constrained('store_orders')
                ->cascadeOnDelete();
            $table->foreignId('store_item_id')
                ->nullable()
                ->constrained('store_items')
                ->nullOnDelete();
            $table->string('name', 150);
            $table->unsignedInteger('quantity');
            $table->unsignedInteger('unit_price');
            $table->unsignedInteger('total_price');
            $table->unsignedInteger('item_idx');
            $table->unsignedInteger('item_opt')->default(0);
            $table->unsignedInteger('duration_idx')->default(0);
            $table->unsignedInteger('server_idx')->default(1);
            $table->string('memo', 120)->default('0');
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_order_items');
    }
};
