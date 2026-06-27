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
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_number')->unique(); // เลขที่ใบเสร็จ (ห้ามซ้ำ)
            $table->string('customer_name'); // ชื่อลูกค้า
            $table->string('customer_phone')->nullable(); // เบอร์โทร
            $table->text('customer_address')->nullable(); // ที่อยู่
            $table->decimal('subtotal', 10, 2); // ยอดรวมเงินก่อนหักส่วนลด
            $table->decimal('discount', 10, 2)->default(0.00); // ส่วนลด
            $table->decimal('net_total', 10, 2); // ยอดเงินสุทธิ
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};
