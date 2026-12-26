<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('company')->nullable();
            $table->string('email')->index();
            $table->string('phone', 60)->nullable();
            $table->string('country', 100)->nullable();
            $table->string('quantity')->nullable();
            $table->text('message')->nullable();
            // Product names as they were when the request was sent.
            $table->json('products');
            $table->string('channel', 20)->default('website');
            $table->string('status', 20)->default('new')->index();
            $table->timestamp('notified_at')->nullable();
            $table->timestamps();
            $table->index('created_at');
        });

        Schema::create('quote_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_notes');
        Schema::dropIfExists('quotes');
    }
};
