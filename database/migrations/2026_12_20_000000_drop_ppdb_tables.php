<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::dropIfExists('ppdb_documents');
        Schema::dropIfExists('ppdb_registrations');
        Schema::dropIfExists('ppdb_waves');
        Schema::dropIfExists('ppdb_settings');
    }

    public function down(): void
    {
        // PPDB tables are removed and cannot be recreated by this migration.
    }
};
