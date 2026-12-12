<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories'; // database ထဲရှိ table နာမည်
    protected $guarded = [];

    // Food (Menu) များနှင့် One-to-Many ဆက်သွယ်ခြင်း
    public function foods()
    {
        return $this->hasMany(Food::class, 'category_id');
    }
}
