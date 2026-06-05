<?php

use App\Models\Patien;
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
        Schema::create('queues', function (Blueprint $table) {
            $table->id();
            $table->string('registration_code')->unique();
            $table->foreignIdFor(Patien::class)->constrained()->cascadeOnDelete();
            $table->dateTime('scheduled_at');
            $table->integer('queue_number');
            $table->enum('status', ['waiting', 'in_progress', 'completed'])->default('waiting');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};
