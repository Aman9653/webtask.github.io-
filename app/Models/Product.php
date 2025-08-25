<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'product'; // if table is singular
    protected $fillable = ['name', 'cat', 'qty', 'price'];
}
