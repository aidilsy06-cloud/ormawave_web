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
        Schema::create('document_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('ormawa_id')->nullable(); // Target ormawa (null if directly to MPM/campus administration)
            $table->string('type'); // 'aktif_organisasi' (Student -> Ormawa), 'izin_kegiatan' (Ormawa -> MPM)
            $table->string('purpose'); // Purpose of letter
            $table->text('content'); // Dynamic details/content
            $table->string('status')->default('pending'); // 'pending', 'approved', 'rejected'
            $table->text('status_note')->nullable(); // rejection reason
            $table->string('signed_path')->nullable(); // uploaded signature/stamp path, or signed PDF
            $table->unsignedBigInteger('processed_by')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('ormawa_id')->references('id')->on('ormawas')->onDelete('cascade');
            $table->foreign('processed_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_requests');
    }
};
