<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('global_items', function (Blueprint $table) {
            if (!Schema::hasColumn('global_items', 'image_path')) {
                $table->string('image_path')->nullable()->after('price');
            }
        });
    }

    public function down(): void
    {
        Schema::table('global_items', function (Blueprint $table) {
            if (Schema::hasColumn('global_items', 'image_path')) {
                $table->dropColumn('image_path');
            }
        });
    }
};
