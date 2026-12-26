<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->date('issued_on');
            $table->date('valid_until');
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
        Schema::dropIfExists('quotations');
    }
};
