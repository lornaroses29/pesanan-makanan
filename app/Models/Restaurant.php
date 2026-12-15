<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    protected $primaryKey = 'restaurant_id';
    public $timestamps = false;
    protected $guarded = [];

    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'restaurant_menu', 'restaurant_id', 'menu_id', 'restaurant_id', 'menu_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'restaurant_id', 'restaurant_id');
    }
}
