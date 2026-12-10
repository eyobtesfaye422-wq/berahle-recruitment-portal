<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{

    public function up(): void
    {

        Schema::create('interview_evaluations', function (Blueprint $table) {


            $table->id();


            $table->foreignId('applicant_id')
                  ->constrained()
                  ->cascadeOnDelete();


            $table->integer('technical_score')
                  ->default(0);


            $table->integer('experience_score')
                  ->default(0);


            $table->integer('communication_score')
                  ->default(0);


            $table->integer('professionalism_score')
                  ->default(0);


            $table->integer('total_score')
                  ->default(0);


            $table->text('comments')
                  ->nullable();


            $table->string('interviewer')
                  ->nullable();


            $table->timestamps();


        });

    }



    public function down(): void
    {

        Schema::dropIfExists('interview_evaluations');

    }


};