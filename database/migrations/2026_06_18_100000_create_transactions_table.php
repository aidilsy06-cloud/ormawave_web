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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ormawa_id');
            $table->string('type'); // 'debit' (pemasukan), 'credit' (pengeluaran)
            $table->unsignedBigInteger('amount'); // amount in Rupiah
            $table->string('description');
            $table->string('receipt')->nullable(); // proof of purchase file path
            $table->date('transaction_date');
            $table->timestamps();

            $table->foreign('ormawa_id')->references('id')->on('ormawas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
