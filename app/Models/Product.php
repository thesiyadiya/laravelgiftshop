<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // આ લાઈન ઉમેરો: જે ડેટાબેઝના ટેબલના કોલમ નામ છે
    protected $fillable = ['name', 'price', 'stock', 'image', 'thumbnail', 'category'];
}