<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    protected $fillable = [
        'supplier_id', 
        'product_code', 
        'product_name', 
        'price', 
        'quantity'
    ];

    // THIS IS REQUIRED to show the supplier name on the inventory page
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}