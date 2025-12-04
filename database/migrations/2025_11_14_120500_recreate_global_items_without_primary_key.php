<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('global_items');

        Schema::create('global_items', function (Blueprint $table) {
            $table->unsignedBigInteger('id');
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
};
