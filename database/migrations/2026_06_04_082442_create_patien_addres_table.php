<?php

use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use App\Models\Patien;
use App\Models\Provinsi;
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
        Schema::create('patien_addres', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Patien::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Provinsi::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Kabupaten::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Kecamatan::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Kelurahan::class)->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patien_addres');
    }
};
