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
        Schema::create('evaluation_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('target_label')->default('Negative');
            $table->unsignedInteger('total_items')->default(0);
            $table->unsignedInteger('correct_items')->default(0);
            $table->decimal('accuracy', 8, 4)->default(0);
            $table->decimal('precision', 8, 4)->default(0);
            $table->decimal('recall', 8, 4)->default(0);
            $table->decimal('f1_score', 8, 4)->default(0);
            $table->unsignedInteger('true_positives')->default(0);
            $table->unsignedInteger('false_positives')->default(0);
            $table->unsignedInteger('true_negatives')->default(0);
            $table->unsignedInteger('false_negatives')->default(0);
            $table->json('result_json');
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluation_reports');
    }
};
