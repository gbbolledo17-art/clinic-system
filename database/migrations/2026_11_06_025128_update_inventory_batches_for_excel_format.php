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
    Schema::table('inventory_batches', function (Blueprint $table) {
        // Add the missing columns from the Excel headers
        $table->string('date_purchase_received')->nullable()->after('medicine_id');
        $table->integer('qty_invoice_receipt')->default(0)->after('date_purchase_received');
        $table->integer('total_discrepancy')->default(0)->after('qty_invoice_receipt');
        $table->string('unit')->nullable()->after('lot_no');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventory_batches', function (Blueprint $table) {
            //
        });
    }
};
