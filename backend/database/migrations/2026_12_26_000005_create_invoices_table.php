<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->date('issued_on');
            $table->date('delivery_on')->nullable();
            $table->string('po_number', 100)->nullable();
            $table->string('place_of_supply', 500)->nullable();
            $table->string('customer_name');
            $table->string('customer_tin', 60)->nullable();
            $table->string('customer_address', 500)->nullable();
            $table->string('customer_phone', 60)->nullable();
            $table->string('currency', 3)->default('LKR');
            // Each line: description, pack, qty, price.
            $table->json('items');
            $table->decimal('vat_rate', 5, 2)->default(0);
            $table->string('payment_terms')->nullable();
            $table->string('delivery')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
