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
        // 1. Create elections table
        Schema::create('elections', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ormawa_id')->nullable(); // nullable for BEM/MPM/campus-wide election
            $table->string('title');
            $table->text('description')->nullable();
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->string('status')->default('upcoming'); // 'upcoming', 'active', 'completed'
            $table->timestamps();

            $table->foreign('ormawa_id')->references('id')->on('ormawas')->onDelete('cascade');
        });

        // 2. Create candidates table
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('election_id');
            $table->string('name');
            $table->string('nim')->nullable();
            $table->string('photo')->nullable();
            $table->text('vision')->nullable();
            $table->text('mission')->nullable();
            $table->text('program_work')->nullable();
            $table->timestamps();

            $table->foreign('election_id')->references('id')->on('elections')->onDelete('cascade');
        });

        // 3. Create votes table
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('election_id');
            $table->unsignedBigInteger('candidate_id');
            $table->unsignedBigInteger('user_id');
            $table->timestamps();

            $table->foreign('election_id')->references('id')->on('elections')->onDelete('cascade');
            $table->foreign('candidate_id')->references('id')->on('candidates')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            // Limit 1 vote per user per election
            $table->unique(['election_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votes');
        Schema::dropIfExists('candidates');
        Schema::dropIfExists('elections');
    }
};
