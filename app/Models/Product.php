<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // อนุญาตให้แก้ไขเฉพาะชื่อและราคา
    protected $fillable = ['name', 'price']; 
}