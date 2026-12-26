<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('label', 60);
            $table->string('description', 500)->nullable();
            $table->string('summary')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->unsignedInteger('home_sort')->default(0);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('code', 60)->nullable();
            $table->string('tag', 30)->nullable();
            $table->boolean('tag_accent')->default(false);
            $table->text('description');
            $table->string('image')->nullable();
            $table->json('features');
            $table->json('specs');
            $table->json('colours');
            $table->string('material');
            $table->string('thickness')->nullable();
            $table->string('packing')->nullable();
            $table->unsignedSmallInteger('catalogue_page')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer');
            $table->boolean('show_on_home')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key', 100)->primary();
            $table->text('value')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
    }
};
