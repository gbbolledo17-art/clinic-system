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
        $table->integer('qty_invoice_receipt')->nullable()->change();
        $table->integer('received')->nullable()->change();
        $table->integer('beginning_stock')->nullable()->change();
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
