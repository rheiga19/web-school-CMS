<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ppdb_documents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ppdb_registration_id')
                  ->constrained('ppdb_registrations')
                  ->cascadeOnDelete();

            $table->string('ijazah')->nullable();
            $table->string('kk')->nullable();
            $table->string('akta')->nullable();
            $table->string('foto')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppdb_documents');
    }
};

