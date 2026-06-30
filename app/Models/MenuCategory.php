<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuCategory extends Model
{
    protected $table = 'menu_category';
    protected $primaryKey = 'category_id';

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class, 'category', 'category_id');
    }
}