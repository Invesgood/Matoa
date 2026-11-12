<?php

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
        Schema::create('careers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('field')->index();
            $table->string('riasec_codes', 6);
            $table->text('summary');
            $table->text('study_topics');
            $table->text('supporting_subjects');
            $table->text('career_prospects');
            $table->text('skills_needed');
            $table->string('source_name');
            $table->string('source_url');
            $table->date('source_updated_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('careers');
    }
};
