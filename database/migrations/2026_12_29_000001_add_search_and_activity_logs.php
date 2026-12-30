<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('candidate_profiles', function (Blueprint $table) {
            // Candidates are hidden from search until they opt in
            $table->boolean('is_public')->default(false);
            $table->string('city', 100)->nullable()->index();
            $table->unsignedTinyInteger('experience_years')->default(0);

            $table->index(['is_public', 'experience_years']);
        });

        // No foreign keys: deleting a user or record must never rewrite the log
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('actor_id')->nullable()->index();
            $table->string('action', 60)->index();
            $table->string('subject_type');
            $table->unsignedBigInteger('subject_id');
            $table->json('metadata')->nullable();
            $table->timestamp('created_at');

            $table->index(['subject_type', 'subject_id']);
        });

        // Move the old status name into the new pipeline
        DB::table('applications')->where('status', 'shortlisted')->update(['status' => 'screening']);
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');

        Schema::table('candidate_profiles', function (Blueprint $table) {
            $table->dropIndex(['is_public', 'experience_years']);
            $table->dropIndex(['city']);
            $table->dropColumn(['is_public', 'city', 'experience_years']);
        });
    }
};
