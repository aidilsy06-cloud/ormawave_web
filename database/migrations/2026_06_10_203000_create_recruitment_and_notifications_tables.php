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
        // 1. Add recruitment columns to ormawas
        Schema::table('ormawas', function (Blueprint $table) {
            $table->boolean('recruitment_open')->default(false)->after('website');
            $table->text('recruitment_description')->nullable()->after('recruitment_open');
        });

        // 2. Create ormawa_applications table
        Schema::create('ormawa_applications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ormawa_id');
            $table->unsignedBigInteger('user_id');
            $table->string('document_path');
            $table->text('notes')->nullable();
            $table->string('status')->default('pending'); // 'pending', 'accepted', 'rejected'
            $table->timestamps();

            $table->foreign('ormawa_id')->references('id')->on('ormawas')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->unique(['ormawa_id', 'user_id']);
        });

        // 3. Create notifications table
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('title');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('ormawa_applications');

        Schema::table('ormawas', function (Blueprint $table) {
            $table->dropColumn(['recruitment_open', 'recruitment_description']);
        });
    }
};
