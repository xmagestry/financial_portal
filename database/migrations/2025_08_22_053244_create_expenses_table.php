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
        Schema::create('expenses', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->uuid('vendor_id')->nullable();
            $t->unsignedBigInteger('category_id')->nullable();  
            $t->date('spend_date');
            $t->decimal('amount',14,2);
            $t->text('description')->nullable();
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
