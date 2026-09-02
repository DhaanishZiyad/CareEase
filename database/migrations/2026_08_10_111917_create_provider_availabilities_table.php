<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('provider_availabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')
                  ->constrained('healthcare_providers')
                  ->cascadeOnDelete();
            // 0 = Sunday, 1 = Monday, … 6 = Saturday (matches Carbon->dayOfWeek)
            $table->tinyInteger('day_of_week');
            $table->string('time'); // e.g. "9:00 AM"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('provider_availabilities');
    }
};
