<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
 
    protected $connection = 'pgsql_products';

    
    protected $table = 'products';

  
    protected $fillable = [
        'name',
        'description',
        'price',
        'vendor_id',
        'status',
        'stock',
    ];


   
}
