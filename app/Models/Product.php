<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;


class Product extends Model implements TranslatableContract
{
    use Translatable;
    use HasFactory;

    protected $guarded = [];
    public $translatedAttributes = ['name','description'];

    public function category()
    {
        return $this->belongsTo(Category::class);

    }//end fo category


    public function getImageAttribute($val)
    {
        return ($val !== null) ? asset('assets/' .$val) : "";


    }
    public function getProfitPercentAttribute()
    {
        $profit = $this->sale_price - $this->purchase_price;
        $profit_percent = $profit * 100 / $this->purchase_price;
        return number_format($profit_percent, 2);

    }//end of get profit attribute

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'product_order');

    }//end of orders
}
