<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('task_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('participant_code', 20)->nullable();
            $table->string('study_condition', 10)->nullable();
            $table->string('screen');
            $table->string('event', 20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_events');
    }
};
