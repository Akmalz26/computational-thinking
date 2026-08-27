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
        Schema::create('model_evaluations', function (Blueprint $table) {
            $table->id();
            $table->double('accuracy');
            $table->double('precision_score');
            $table->double('recall');
            $table->double('f1_score');
            $table->json('confusion_matrix');
            $table->json('classification_report')->nullable();
            $table->integer('dataset_size');
            $table->integer('training_size');
            $table->integer('testing_size');
            $table->string('model_path');
            $table->foreignId('trained_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('trained_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('model_evaluations');
    }
};
