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
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->dateTime('deadline_at')->nullable();
            $table->string('status')->default('draft')->index();
            $table->string('analysis_status')->default('pending')->index();
            $table->unsignedInteger('k_gram_length')->default(25);
            $table->unsignedInteger('window_size')->default(4);
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('analysis_started_at')->nullable();
            $table->timestamp('analysis_finished_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('exams');
    }
};
