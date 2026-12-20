<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Permanently remove Finance Officer accounts and drop legacy finance_officers table if present.
     * Utility meter reading functionality has been transferred to Admin.
     */
    public function up(): void
    {
        if (Schema::hasTable('finance_officers')) {
            Schema::dropIfExists('finance_officers');
        }

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'role')) {
            DB::table('users')
                ->where('role', 'Finance Officer')
                ->delete();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Permanently deleted Finance Officer accounts cannot be restored automatically.
    }
};
