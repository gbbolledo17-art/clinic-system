<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('medicines', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // e.g., Paracetamol+ Ibuprofen/ i-laxx
        $table->string('therapeutic_class')->nullable(); // e.g., PPI, Antacid
        $table->string('unit')->nullable(); // e.g., Tablet, Capsule
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};
