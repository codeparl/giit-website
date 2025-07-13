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
         Schema::create('posts', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('title'); // Blog title
            $table->string('slug')->unique(); // URL-friendly identifier
            $table->longText('content'); // Blog content
            $table->foreignId('author_id')->constrained('users')->onDelete('cascade'); // Author relationship
            $table->string('image')->nullable(); // Featured image for the blog
            $table->text('excerpt')->nullable(); // Short summary of the blog
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft'); // Blog status
            $table->timestamp('published_at')->nullable(); // Optional publication date
            $table->timestamps(); // Created at and Updated at columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
