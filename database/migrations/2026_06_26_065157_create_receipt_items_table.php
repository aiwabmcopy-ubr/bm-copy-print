<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
    {
        Schema::create('receipt_items', function (Blueprint $table) {
            $table->id();
            
            // รหัสเย็บเล่ม: เชื่อมกับตาราง receipts (onDelete cascade คือถ้าลบบิลหลักทิ้ง ให้ลบรายการย่อยพวกนี้ทิ้งไปด้วยเลย)
            $table->foreignId('receipt_id')->constrained()->onDelete('cascade'); 
            
            $table->string('item_name'); // ชื่อรายการ เช่น "ถ่ายเอกสาร A4"
            $table->integer('qty'); // จำนวน
            $table->decimal('price', 10, 2); // ราคาต่อหน่วย
            $table->decimal('total', 10, 2); // ราคารวมของบรรทัดนี้
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receipt_items');
    }
};
