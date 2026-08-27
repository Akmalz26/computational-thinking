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
        Schema::table('model_evaluations', function (Blueprint $table) {
            $table->double('auc_score')->nullable()->after('f1_score');
            $table->json('roc_curve')->nullable()->after('classification_report');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('model_evaluations', function (Blueprint $table) {
            $table->dropColumn(['auc_score', 'roc_curve']);
        });
    }
};
