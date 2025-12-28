<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductBrand extends Model
{
    use HasFactory;

    protected $table = 'product_brands';

    protected $fillable = ['name', 'slug', 'code', 'supplier_id', 'sequence', 'image', 'release date', 'release time', 'is_active', 'created_by', 'updated_by'];

    // handleFileUpload

    public function supplier()
    {
        return $this->belongsTo(\App\Models\CsSupplier::class, 'supplier_id');
    }
}
