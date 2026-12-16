<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'stock', 'min_stock'];

    public function movements()
    {
        return $this->hasMany(StockMovement::class);
    }
}
