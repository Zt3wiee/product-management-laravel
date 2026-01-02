<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestproductModel extends Model
{
    public $timestamps = false;
    protected $table = 'testproducts';
    protected $fillable = ['name' , 'price','quantity', 'description', 'image'];
}
