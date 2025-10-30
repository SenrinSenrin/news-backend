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
        Schema::create('news_articles', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Title of the news
            $table->string('slug')->unique(); // URL-friendly version of title
            $table->text('content'); // Full content of news
            $table->string('image_url')->nullable(); // Cover image
            $table->foreignId('category_id')->constrained('news_categories')->onDelete('cascade'); // FK to categories.id
            $table->foreignId('author_id')->constrained('users')->onDelete('cascade'); // FK to users.id
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft'); // Article status
            $table->timestamp('published_at')->nullable(); // Publish time
            $table->timestamps(); // Created at & updated at
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news_articles');
    }
};
