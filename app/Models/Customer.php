<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    // ตัวนี้คือการบอกป้อนข้อมูลว่า "อนุญาตให้บันทึกข้อมูลลงช่องเหล่านี้ได้" (เพื่อความปลอดภัย)
    protected $fillable = ['name', 'phone', 'customer_code','address'];
}