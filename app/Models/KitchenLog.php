<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KitchenLog extends Model
{
    protected $primaryKey = 'order_id';
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];
}
