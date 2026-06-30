<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $table = 'menu_item';
    protected $primaryKey = 'menu_item_id';

    public function category()
    {
        return $this->belongsTo(MenuCategory::class, 'category', 'category_id');
    }
}