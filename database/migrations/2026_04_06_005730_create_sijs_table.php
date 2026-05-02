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
       Schema::create('sijs', function (Blueprint $table) {
        $table->id();
        $table->text('nama');
        $table->string('nrp'); 
        $table->text('tujuan');
        $table->date('tanggal_berangkat');
        $table->date('tanggal_kembali');
        $table->text('keperluan');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sijs');
    }
};
