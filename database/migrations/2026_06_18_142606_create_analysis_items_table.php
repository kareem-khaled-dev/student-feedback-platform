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
        Schema::create('analysis_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('analysis_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('source_id')->nullable();
            $table->text('original_text');
            $table->text('cleaned_text')->nullable();
            $table->string('sentiment')->nullable()->index();
            $table->decimal('sentiment_score', 8, 4)->nullable();
            $table->json('tokens')->nullable();
            $table->json('filtered_tokens')->nullable();
            $table->json('lemmas')->nullable();
            $table->json('keywords')->nullable();
            $table->json('topics')->nullable();
            $table->timestamps();

            $table->index(['analysis_id', 'sentiment']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('analysis_items');
    }
};
