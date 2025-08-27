<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('clients', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('name');
            $t->string('type')->default('CORPORATE');
            $t->string('contact_email')->nullable();
            $t->string('contact_phone')->nullable();
            $t->timestamps();
        });

        Schema::create('vendors', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('name');
            $t->string('category')->nullable();
            $t->string('contact_email')->nullable();
            $t->string('contact_phone')->nullable();
            $t->timestamps();
        });

        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('type'); // INCOME or EXPENSE
            $t->unsignedBigInteger('parent_id')->nullable();
        });

        Schema::create('invoices', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->uuid('client_id');
            $t->string('invoice_no')->unique();
            $t->date('issue_date');
            $t->date('due_date');
            $t->string('status')->default('UNPAID');
            $t->decimal('subtotal',14,2);
            $t->decimal('tax',14,2)->default(0);
            $t->decimal('total',14,2);
            $t->timestamps();
        });

        Schema::create('invoice_payments', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->uuid('invoice_id');
            $t->date('payment_date');
            $t->decimal('amount',14,2);
            $t->timestamps();
        });

        Schema::create('bills', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->uuid('vendor_id');
            $t->string('bill_no')->unique();
            $t->date('bill_date');
            $t->date('due_date');
            $t->string('status')->default('UNPAID');
            $t->decimal('subtotal',14,2);
            $t->decimal('tax',14,2)->default(0);
            $t->decimal('total',14,2);
            $t->timestamps();
        });

        Schema::create('bill_payments', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->uuid('bill_id');
            $t->date('payment_date');
            $t->decimal('amount',14,2);
            $t->timestamps();
        });
        
    }

    public function down(): void {
        Schema::dropIfExists('bill_payments');
        Schema::dropIfExists('bills');
        Schema::dropIfExists('invoice_payments');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('vendors');
        Schema::dropIfExists('clients');
    }
};
