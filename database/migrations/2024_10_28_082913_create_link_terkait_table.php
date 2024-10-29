<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('link_terkait', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('url');
        $table->string('image')->nullable();
        $table->text('deskripsi')->nullable();
        $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
        $table->timestamps();
});

    }

    public function down()
    {
        Schema::dropIfExists('link_terkait');
    }
};
