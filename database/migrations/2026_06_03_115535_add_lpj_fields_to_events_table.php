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
        Schema::table('events', function (Blueprint $table) {
            $table->string('lpj_file')->nullable();
            $table->string('lpj_status')->default('none'); // 'none', 'pending', 'approved', 'rejected'
            $table->text('lpj_note')->nullable();
            $table->integer('actual_budget')->nullable();
            $table->dateTime('lpj_uploaded_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['lpj_file', 'lpj_status', 'lpj_note', 'actual_budget', 'lpj_uploaded_at']);
        });
    }
};
