<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_category_id')
                ->constrained('store_categories')
                ->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('slug', 180)->unique();
            $table->string('summary', 160)->nullable();
            $table->text('description')->nullable();
            $table->string('image_path', 255)->nullable();
            $table->unsignedInteger('item_idx');
            $table->unsignedInteger('item_opt')->default(0);
            $table->unsignedInteger('duration_idx')->default(0);
            $table->unsignedInteger('server_idx')->default(1);
            $table->unsignedInteger('price');
            $table->unsignedInteger('stock')->nullable();
            $table->unsignedInteger('max_per_order')->nullable();
            $table->unsignedInteger('max_per_player')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_items');
    }
};
