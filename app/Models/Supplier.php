<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Supplier extends Model
{
    use HasFactory;

    // This allows Laravel to save data to these columns
    // app/Models/Supplier.php
protected $fillable = ['supplier_name', 'supplier_code', 'contact_person', 'phone'];

    /**
     * Relationship: A supplier provides many products
     */
    // app/Models/Supplier.php
public function products() {
    return $this->hasMany(Product::class);
}
}