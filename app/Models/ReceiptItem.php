<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReceiptItem extends Model
{
    // กำหนดช่องที่อนุญาตให้บันทึกข้อมูลได้
    protected $fillable = [
        'receipt_id', 
        'item_name', 
        'qty', 
        'price', 
        'total'
    ];
}