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
        Schema::create('evaluation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_report_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('source_id')->nullable();
            $table->text('feedback');
            $table->string('expected_label')->index();
            $table->string('predicted_label')->nullable()->index();
            $table->decimal('predicted_score', 8, 4)->nullable();
            $table->boolean('is_correct')->default(false)->index();
            $table->json('analysis_payload')->nullable();
            $table->timestamps();

            $table->index(['evaluation_report_id', 'is_correct']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluation_items');
    }
};
