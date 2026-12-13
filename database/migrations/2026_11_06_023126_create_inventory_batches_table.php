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
    Schema::create('inventory_batches', function (Blueprint $table) {
        $table->id();
        $table->foreignId('medicine_id')->constrained()->onDelete('cascade');
        $table->string('lot_no')->nullable();
        $table->string('expiry_date')->nullable(); // Format: MM-YYYY
        
        // Balances
        $table->integer('beginning_stock')->default(0);
        $table->integer('received')->default(0);
        $table->integer('dispensed')->default(0);
        $table->integer('expired')->default(0);
        
        // Automatically calculate ending stock: Beginning + Received - Dispensed - Expired
        $table->integer('ending_stock')->default(0); 
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_batches');
    }
};
