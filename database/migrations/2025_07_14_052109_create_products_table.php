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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category');
            $table->text('description')->nullable();
             $table->longText('content')->nullable();
            $table->string('image')->nullable(); // main image
            $table->string('student_name')->nullable();
            $table->string('course')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->decimal('price', 10, 2)->nullable(); // if products can be sold
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
