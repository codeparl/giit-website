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
        Schema::create('stories', function (Blueprint $table) {
            $table->id();
            $table->string('name');                        // Name of the person giving the testimonial
            $table->string('position')->nullable();
             $table->text('story');                         // The actual testimonial content
            $table->string('image')->nullable();           // Profile image path or URL
            $table->unsignedTinyInteger('rating')->default(5); // Rating from 1 to 5
            $table->tinyInteger('is_featured')->default(0); // For homepage highlights or similar
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stories');
    }
};
