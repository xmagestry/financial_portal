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
        Schema::create('transactions', function (Blueprint $t) {
            $t->uuid('transaction_id')->primary(); // instead of 'id'
            $t->string('source_type');
            $t->uuid('source_id');
            $t->string('direction');
            $t->decimal('amount', 14, 2);
            $t->date('occurred_at');
            $t->timestamps();
    });

}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
