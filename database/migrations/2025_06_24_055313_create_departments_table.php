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

        Schema::create('departments', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('name'); // Department name
            $table->string('image')->nullable();
            $table->text('description')->nullable(); // Optional description
            $table->longText('content')->nullable();
            $table->string('head')->nullable();
            $table->timestamps(); // Created at and Updated at columns
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('title'); // Course title
            $table->text('description')->nullable(); // Optional course description
            $table->longText('content')->nullable(); // Optional course description
            $table->integer('credits'); // Course credit hours
            $table->string('code')->unique(); // Unique course code
            $table->foreignId('department_id')->nullable() // Department association
                ->constrained()
                ->onDelete('cascade'); // Cascade delete if department is deleted
            $table->string('image')->nullable(); // Optional course image
            $table->string('duration')->nullable(); // Duration of the course (e.g., 3 months)
            $table->enum('level', ['short course', 'certificate', 'diploma'])->default('diploma'); // Course difficulty level
            $table->string('menu_group'); // Course menu group
            $table->boolean('is_active')->default(true); // Status of the course
            $table->integer('capacity')->nullable(); // Maximum number of students
            $table->decimal('fee', 10, 2)->nullable(); // Course fee
            $table->timestamps(); // Created at and Updated at columns
        });

        Schema::create('staff', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('first_name'); // Staff first name
            $table->string('last_name'); // Staff last name
            $table->string('email')->unique(); // Unique email address
            $table->string('phone')->nullable(); // Optional phone number
            $table->foreignId('department_id')->nullable() // Department association
                ->constrained()
                ->onDelete('cascade'); // Cascade delete if department is deleted
            $table->string('position'); // Job title or position
            $table->string('photo')->nullable(); // Optional staff photo
            $table->date('hire_date')->nullable(); // Hire date of the staff member
            $table->enum('status', ['active', 'inactive'])->default('active'); // Employment status
            $table->text('bio')->nullable(); // Short biography or description
            $table->timestamps(); // Created at and Updated at columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('staff');
    }
};
