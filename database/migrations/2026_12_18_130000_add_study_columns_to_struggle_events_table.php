<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('struggle_events', function (Blueprint $table) {
            $table->string('participant_code', 20)->nullable()->after('user_id');
            $table->string('study_condition', 10)->nullable()->after('participant_code');
        });
    }

    public function down(): void
    {
        Schema::table('struggle_events', function (Blueprint $table) {
            $table->dropColumn(['participant_code', 'study_condition']);
        });
    }
};
