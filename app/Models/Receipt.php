<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    // กำหนดช่องที่อนุญาตให้บันทึกข้อมูลได้
    protected $fillable = [
        'receipt_number', 
        'customer_name', 
        'customer_phone', 
        'customer_address', 
        'subtotal', 
        'discount', 
        'net_total'
    ];
}