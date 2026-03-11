<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class sections extends Model
{
    protected $guarded = [];
    public function products(){
        return $this->hasMany(products::class);
    }
    public function invoices(){
        return $this->hasMany(products::class);
    }
}
