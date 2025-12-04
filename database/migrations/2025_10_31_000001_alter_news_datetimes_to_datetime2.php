<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("IF EXISTS (SELECT name FROM sys.indexes WHERE name = 'news_published_at_index' AND object_id = OBJECT_ID('news')) DROP INDEX [news_published_at_index] ON [news]");
        DB::statement("ALTER TABLE [news] ALTER COLUMN [published_at] datetime2 NULL");
        DB::statement("ALTER TABLE [news] ALTER COLUMN [created_at] datetime2 NULL");
        DB::statement("ALTER TABLE [news] ALTER COLUMN [updated_at] datetime2 NULL");
        DB::statement("CREATE INDEX [news_published_at_index] ON [news]([published_at])");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE [news] ALTER COLUMN [published_at] datetime NULL");
        DB::statement("ALTER TABLE [news] ALTER COLUMN [created_at] datetime NULL");
        DB::statement("ALTER TABLE [news] ALTER COLUMN [updated_at] datetime NULL");
    }
};
