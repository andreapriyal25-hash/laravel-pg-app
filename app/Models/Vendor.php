<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $fillable = [
        'code',
        'name',
        'email',
        'phone',
        'is_active',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
