<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('Name');
            $table->unsignedBigInteger('CategoryID');
            $table->timestamps();
        });

        Schema::create('suppliers', function (Blueprint $table): void {
            $table->id();
            $table->string('Name');
            $table->string('Street')->nullable();
            $table->string('City')->nullable();
            $table->string('ZipCode')->nullable();
            $table->string('PhoneNumber')->nullable();
            $table->timestamps();
        });

        Schema::create('stocks', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('ProductID');
            $table->decimal('RetailPrice', 10, 2)->default(0);
            $table->integer('StockQuantity')->default(0);
            $table->string('Status')->nullable();
            $table->timestamps();
        });

        Schema::create('stock_ins', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('ProductID');
            $table->unsignedBigInteger('SupplierID');
            $table->decimal('CostPrice', 10, 2)->default(0);
            $table->integer('Quantity')->default(0);
            $table->timestamps();
        });

        Schema::create('reasons', function (Blueprint $table): void {
            $table->id();
            $table->string('Title');
            $table->timestamps();
        });

        Schema::create('customers', function (Blueprint $table): void {
            $table->id();
            $table->string('FirstName');
            $table->string('MiddleName')->nullable();
            $table->string('LastName');
            $table->string('ContactNumber')->nullable();
            $table->timestamps();
        });

        Schema::create('payment_methods', function (Blueprint $table): void {
            $table->id();
            $table->string('Method');
            $table->timestamps();
        });

        Schema::create('payment_terms', function (Blueprint $table): void {
            $table->id();
            $table->string('Term');
            $table->timestamps();
        });

        Schema::create('transactions', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('ProductID');
            $table->unsignedBigInteger('CustomerID')->nullable();
            $table->unsignedBigInteger('PaymentMethodID');
            $table->unsignedBigInteger('PaymentTermID');
            $table->integer('Quantity');
            $table->timestamps();
        });

        Schema::create('stock_outs', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('ProductID');
            $table->unsignedBigInteger('ReasonID');
            $table->integer('Quantity')->default(0);
            $table->unsignedBigInteger('Transaction_ID')->nullable();
            $table->timestamps();
        });

        Schema::create('violations', function (Blueprint $table): void {
            $table->id();
            $table->string('Type');
            $table->timestamps();
        });

        Schema::create('block_lists', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('CustomerID');
            $table->unsignedBigInteger('ViolationID');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('block_lists');
        Schema::dropIfExists('violations');
        Schema::dropIfExists('stock_outs');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('payment_terms');
        Schema::dropIfExists('payment_methods');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('reasons');
        Schema::dropIfExists('stock_ins');
        Schema::dropIfExists('stocks');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
    }
};
