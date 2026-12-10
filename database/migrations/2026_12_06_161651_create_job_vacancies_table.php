<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_vacancies', function (Blueprint $table) {

            $table->id();

            $table->string('title');
            $table->string('department')->nullable();
            $table->string('employment_type')->nullable();
            $table->integer('positions')->default(1);

            $table->text('qualification')->nullable();
            $table->text('experience')->nullable();
            $table->text('description')->nullable();

            $table->date('deadline');

            $table->enum('status', ['Open','Closed'])
                  ->default('Open');

            $table->timestamps();

        });
    }


    public function down(): void
    {
        Schema::dropIfExists('job_vacancies');
    }
};