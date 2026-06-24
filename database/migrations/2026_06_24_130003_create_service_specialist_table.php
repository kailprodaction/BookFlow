<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Which specialists can perform which services (many-to-many).
        Schema::create('service_specialist', function (Blueprint $table) {
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('specialist_id')->constrained()->cascadeOnDelete();
            $table->primary(['service_id', 'specialist_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_specialist');
    }
};
