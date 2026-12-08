<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsultasi_kerusakans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('konsultasi_id')->constrained('konsultasis')->onDelete('cascade');
            $table->foreignId('kerusakan_id')->constrained('kerusakans')->onDelete('cascade');
            $table->unique(['konsultasi_id', 'kerusakan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsultasi_kerusakans');
    }
};
