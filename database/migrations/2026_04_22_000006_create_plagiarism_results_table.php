<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('plagiarism_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->cascadeOnDelete();
            $table->foreignId('submission_a_id')->constrained('submissions')->cascadeOnDelete();
            $table->foreignId('submission_b_id')->constrained('submissions')->cascadeOnDelete();
            $table->decimal('similarity_score', 5, 2)->default(0);
            $table->unsignedInteger('matching_fingerprint_count')->nullable();
            $table->string('status')->default('pending')->index();
            $table->json('details')->nullable();
            $table->timestamps();

            $table->unique(['exam_id', 'submission_a_id', 'submission_b_id'], 'plagiarism_results_unique_pair');
            $table->index(['exam_id', 'similarity_score']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('plagiarism_results');
    }
};
