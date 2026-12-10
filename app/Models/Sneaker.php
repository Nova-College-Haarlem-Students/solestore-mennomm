<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sneaker extends Model
{
     protected $fillable = [
        'brand_id',
        'name',
        'colorway',
        'release_year',
        'description',
    ];
public function brands()
{
    return $this->belongsTo(Brand::class);
}
    }
