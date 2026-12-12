<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    protected $table = 'food';
    protected $guarded = [];

    // Category တစ်ခုခုနဲ့ ချိတ်ဆက်ခြင်း (Many-to-One Relationship)
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
