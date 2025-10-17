<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('yafi_540133_pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pekerjaan_id')->constrained('yafi_540133_pekerjaan')->cascadeOnDelete();
            $table->string('nama');
            $table->string('email')->unique();
            $table->enum('gender', ['male','female']);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('yafi_540133_pegawai');
    }
};
