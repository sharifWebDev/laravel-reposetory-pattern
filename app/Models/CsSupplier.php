<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CsSupplier extends Model
{
    use HasFactory;

    protected $table = 'cs_suppliers';

    protected $fillable = ['prod_cat_id', 'code', 'name', 'phone_no', 'email', 'address', 'avatar_url', 'is_active', 'sequence', 'created_by', 'updated_by'];

    public function productBrands()
    {
        return $this->hasMany(\App\Models\ProductBrand::class, 'supplier_id');
    }
}
