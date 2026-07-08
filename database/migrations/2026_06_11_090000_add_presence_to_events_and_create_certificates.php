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
        // 1. Add presence fields to events table
        Schema::table('events', function (Blueprint $table) {
            $table->string('presence_code')->nullable()->after('image');
            $table->timestamp('presence_expires_at')->nullable()->after('presence_code');
            $table->boolean('presence_active')->default(false)->after('presence_expires_at');
        });

        // 2. Create certificates table
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_registration_id');
            $table->string('certificate_code')->unique();
            $table->string('verification_hash')->unique();
            $table->timestamps();

            $table->foreign('event_registration_id')
                  ->references('id')
                  ->on('event_registrations')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');

        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['presence_code', 'presence_expires_at', 'presence_active']);
        });
    }
};
