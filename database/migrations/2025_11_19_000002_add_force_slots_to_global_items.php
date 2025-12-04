<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('global_items', function (Blueprint $table) {
            if (!Schema::hasColumn('global_items', 'force_slots')) {
                $table->json('force_slots')->nullable()->after('meta');
            }
        });

        if (Schema::hasColumn('global_items', 'meta')) {
            DB::table('global_items')
                ->select('id', 'meta')
                ->chunkById(200, function ($items) {
                    foreach ($items as $item) {
                        $meta = json_decode($item->meta ?? '{}', true);

                        if (!is_array($meta) || empty($meta['force_slots'])) {
                            continue;
                        }

                        $slots = collect($meta['force_slots'])
                            ->filter(fn ($slot) => is_numeric($slot))
                            ->map(fn ($slot) => (int) $slot)
                            ->filter(fn ($slot) => $slot >= 0)
                            ->values()
                            ->all();

                        if ($slots === []) {
                            continue;
                        }

                        DB::table('global_items')
                            ->where('id', $item->id)
                            ->update(['force_slots' => json_encode($slots)]);
                    }
                });
        }
    }

    public function down(): void
    {
        Schema::table('global_items', function (Blueprint $table) {
            if (Schema::hasColumn('global_items', 'force_slots')) {
                $table->dropColumn('force_slots');
            }
        });
    }
};
