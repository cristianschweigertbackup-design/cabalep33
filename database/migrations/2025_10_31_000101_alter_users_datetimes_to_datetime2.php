<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("ALTER TABLE [users] ALTER COLUMN [email_verified_at] datetime2 NULL");
        DB::statement("ALTER TABLE [users] ALTER COLUMN [created_at] datetime2 NULL");
        DB::statement("ALTER TABLE [users] ALTER COLUMN [updated_at] datetime2 NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE [users] ALTER COLUMN [email_verified_at] datetime NULL");
        DB::statement("ALTER TABLE [users] ALTER COLUMN [created_at] datetime NULL");
        DB::statement("ALTER TABLE [users] ALTER COLUMN [updated_at] datetime NULL");
    }
};

