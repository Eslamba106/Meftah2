<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductBranchStock extends Model
{
    protected $fillable = ['branch_id','product_id', 'variant', 'sku', 'price', 'qty', 'image'];
    //
    public function product(){
    	return $this->belongsTo(Product::class);
    }

    public function wholesalePrices() {
        return $this->hasMany(WholesalePrice::class);
    }
}
