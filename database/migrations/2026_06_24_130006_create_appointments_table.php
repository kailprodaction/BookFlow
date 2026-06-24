<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();      // the client
            $table->foreignId('specialist_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();

            $table->dateTime('starts_at');
            $table->dateTime('ends_at');

            // Price captured at booking time so later price changes do not rewrite history.
            $table->decimal('price', 10, 2)->default(0);
            $table->enum('status', ['pending', 'confirmed', 'cancelled', 'completed'])
                ->default('confirmed')
                ->index();
            $table->text('notes')->nullable();
            $table->timestamp('cancelled_at')->nullable();

            // Double-booking guard: mirrors starts_at while the appointment is "live"
            // and is NULL once cancelled. The unique index allows many NULLs but only
            // one active appointment per specialist per start time. This turns a race
            // condition into a catchable UniqueConstraintViolationException.
            $table->dateTime('active_slot')->nullable();

            $table->timestamps();

            $table->unique(['specialist_id', 'active_slot']);
            $table->index(['specialist_id', 'starts_at']);
            $table->index(['user_id', 'starts_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
