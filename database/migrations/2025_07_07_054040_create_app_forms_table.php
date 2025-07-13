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
        Schema::create('app_forms', function (Blueprint $table) {
                $table->id();

            // Section 1: Study Program
            $table->string('study_program'); // radio
            $table->string('passport_photo'); // file (image path)

            // Section 2: Personal Info
            $table->string('surname'); // text
            $table->string('given_name'); // text
            $table->string('other_names')->nullable(); // text
            $table->string('gender'); // radio
            $table->date('date_of_birth'); // date
            $table->string('id_proof'); // file (string path)
            $table->string('residence'); // text
            $table->string('district'); // text
            $table->string('nationality'); // text
            $table->string('email')->nullable(); // email
            $table->string('phone'); // tel

            // Section 3: Course Program
            $table->string('first_choice')->nullable();; // select
            $table->string('second_choice')->nullable(); // select
            $table->string('session_of_study'); // radio

            // Section 4: Academic Qualifications
            $table->string('uce'); // file
            $table->string('uace')->nullable(); // file
            $table->string('former_school')->nullable(); // text
            $table->string('transcript')->nullable();; // file

            // Section 5: Guardian Info
            $table->string('guardians'); // text
            $table->string('guardian_residence')->nullable();; // text
            $table->string('guardian_occupation')->nullable();; // text
            $table->string('guardian_contact')->nullable();; // tel

            // Section 6: Additional Info
            $table->string('hostel')->nullable(); // select
            $table->string('how_did_you_hear')->nullable(); // select
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_forms');
    }
};
