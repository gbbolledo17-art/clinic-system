<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'therapeutic_class', 'unit'];

    public function batches()
    {
        return $this->hasMany(InventoryBatch::class);
    }
    
    // Helper to get total stock across all batches
    public function getTotalStockAttribute()
    {
        return $this->batches->sum('ending_stock');
    }
}