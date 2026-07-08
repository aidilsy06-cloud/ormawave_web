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
        // 1. Create ormawas table
        Schema::create('ormawas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category'); // e.g. 'Himpunan', 'UKM', 'BEM'
            $table->text('description')->nullable();
            $table->string('logo')->nullable();
            $table->text('vision')->nullable();
            $table->text('mission')->nullable();
            $table->string('instagram')->nullable();
            $table->string('facebook')->nullable();
            $table->string('website')->nullable();
            $table->timestamps();
        });

        // 2. Add foreign key constraint on users.ormawa_id referencing ormawas.id
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('ormawa_id')->references('id')->on('ormawas')->onDelete('set null');
        });

        // 3. Create ormawa_members table
        Schema::create('ormawa_members', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ormawa_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('name');
            $table->string('position'); // e.g. Ketua, Sekretaris, Bendahara, Anggota
            $table->boolean('is_bph')->default(false);
            $table->string('avatar')->nullable();
            $table->timestamps();

            $table->foreign('ormawa_id')->references('id')->on('ormawas')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });

        // 4. Create events table
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ormawa_id');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('location');
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->string('image')->nullable();
            $table->string('status')->default('upcoming'); // 'upcoming', 'ongoing', 'completed'
            $table->timestamps();

            $table->foreign('ormawa_id')->references('id')->on('ormawas')->onDelete('cascade');
        });

        // 5. Create event_registrations table (students register to attend events)
        Schema::create('event_registrations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->unsignedBigInteger('user_id');
            $table->string('status')->default('registered'); // 'registered', 'attended', 'cancelled'
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            // Student can register for a specific event only once
            $table->unique(['event_id', 'user_id']);
        });

        // 6. Create documentations table (photo/video gallery)
        Schema::create('documentations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ormawa_id');
            $table->unsignedBigInteger('event_id')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image_path');
            $table->timestamps();

            $table->foreign('ormawa_id')->references('id')->on('ormawas')->onDelete('cascade');
            $table->foreign('event_id')->references('id')->on('events')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documentations');
        Schema::dropIfExists('event_registrations');
        Schema::dropIfExists('events');
        Schema::dropIfExists('ormawa_members');

        // Drop foreign key on users first before dropping ormawas
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['ormawa_id']);
        });
        
        Schema::dropIfExists('ormawas');
    }
};
