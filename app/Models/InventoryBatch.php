<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'medicine_id', 'date_purchase_received', 'qty_invoice_receipt', 'total_discrepancy',
        'lot_no', 'expiry_date', 'unit',
        'beginning_stock', 'received', 'dispensed', 'expired', 'ending_stock',
        'unit_cost', 'total_cost'
    ];

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }
}