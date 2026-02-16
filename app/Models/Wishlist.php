<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    // ડેટાબેઝ ટેબલનું નામ (જો અલગ હોય તો)
    protected $table = 'wishlists';

    protected $fillable = ['user_id', 'product_id'];

    // Product સાથેનું રિલેશન
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}