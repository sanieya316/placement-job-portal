<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('opportunities', function (Blueprint $table) {
            $table->string('work_mode', 20)->default('onsite')->index();
            $table->string('city', 100)->nullable()->index();
            $table->string('type', 20)->default('full-time')->index();
            $table->date('deadline')->nullable();
        });

        Schema::create('opportunity_skill', function (Blueprint $table) {
            $table->foreignId('opportunity_id')->constrained()->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $table->primary(['opportunity_id', 'skill_id']);
        });

        Schema::table('applications', function (Blueprint $table) {
            $table->text('cover_letter')->nullable();
            $table->string('resume_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn(['cover_letter', 'resume_path']);
        });

        Schema::dropIfExists('opportunity_skill');

        Schema::table('opportunities', function (Blueprint $table) {
            $table->dropIndex(['work_mode']);
            $table->dropIndex(['city']);
            $table->dropIndex(['type']);
            $table->dropColumn(['work_mode', 'city', 'type', 'deadline']);
        });
    }
};
