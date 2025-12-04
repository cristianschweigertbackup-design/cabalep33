<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('store_order_items') && Schema::hasColumn('store_order_items', 'store_item_id')) {
            Schema::table('store_order_items', function (Blueprint $table) {
                $table->dropForeign(['store_item_id']);
            });
        }

        Schema::dropIfExists('store_items');

        Schema::create('global_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('itemable_id');
            $table->string('itemable_type', 255);
            $table->string('name', 255);
            $table->unsignedBigInteger('item_idx');
            $table->unsignedBigInteger('opt_idx')->default(0);
            $table->unsignedInteger('bound_idx')->default(0);
            $table->unsignedInteger('duration_idx')->default(0);
            $table->unsignedBigInteger('upgrade_idx')->default(0);
            $table->unsignedInteger('quantity')->default(1);
            $table->text('description')->nullable();
            $table->softDeletes();
            $table->timestamps();
            $table->unsignedBigInteger('divine_idx')->default(0);
            $table->unsignedBigInteger('extreme_idx')->default(0);
            $table->unsignedTinyInteger('send_type')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('global_items');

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

        if (Schema::hasTable('store_order_items') && Schema::hasColumn('store_order_items', 'store_item_id')) {
            Schema::table('store_order_items', function (Blueprint $table) {
                $table->foreign('store_item_id')
                    ->references('id')
                    ->on('store_items')
                    ->nullOnDelete();
            });
        }
    }
};
