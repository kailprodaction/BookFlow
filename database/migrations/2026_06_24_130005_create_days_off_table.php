<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // A full-day block. If specialist_id is NULL the day off is global
        // (e.g. a public holiday) and applies to every specialist.
        Schema::create('days_off', function (Blueprint $table) {
            $table->id();
            $table->foreignId('specialist_id')->nullable()->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->string('reason')->nullable();
            $table->timestamps();

            $table->unique(['specialist_id', 'date']);
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('days_off');
    }
};
