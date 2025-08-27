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
       Schema::create('ai_training_samples', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->text('text');               // description + vendor combined
            $t->unsignedBigInteger('category_id'); // label
            $t->string('source')->default('SEED'); // SEED or USER
            $t->timestamps();

            $t->foreign('category_id')->references('id')->on('categories')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_training_samples');
    }
};
