<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('excerpt', 300);
            $table->mediumText('body'); // MySQL "text" is too small for a long article in Sinhala or Tamil.
            $table->string('image')->nullable();
            // A published post with a future date appears on that day.
            $table->boolean('is_published')->default(false);
            $table->date('published_on')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
