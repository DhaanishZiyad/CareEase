<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('struggle_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->nullOnDelete()->constrained('users');
            $table->string('screen');
            $table->string('event_type');
            $table->integer('trigger_value');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('struggle_events');
    }
};
