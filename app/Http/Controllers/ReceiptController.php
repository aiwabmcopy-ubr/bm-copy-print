<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReceiptController extends Controller
{
    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $products = Product::orderBy('name')->get(); 

        return view('receipts.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        // 1. สร้างเลขที่ใบเสร็จอัตโนมัติ
        $last = Receipt::latest()->first();
        $number = $last ? ((int) substr($last->receipt_number, 8)) + 1 : 1;
        $receiptNumber = 'RC' . date('Y') . str_pad($number, 5, '0', STR_PAD_LEFT);

        DB::transaction(function () use ($request, $receiptNumber) {
            // 2. บันทึกข้อมูลหัวบิล
            $receipt = Receipt::create([
                'receipt_number' => $receiptNumber,
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'customer_address' => $request->customer_address,
                'subtotal' => $request->subtotal,
                'discount' => $request->discount ?? 0,
                'net_total' => $request->net_total,
            ]);

            // 3. บันทึกรายการสินค้า (Loop ผ่านรายการที่ส่งมาจากฟอร์ม)
            if ($request->has('items')) {
                foreach ($request->items as $item) {
                    ReceiptItem::create([
                        'receipt_id' => $receipt->id,
                        'item_name' => $item['name'],
                        'qty' => $item['qty'],
                        'price' => $item['price'],
                        'total' => $item['qty'] * $item['price'],
                    ]);
                }
            }
        });

        return redirect('/receipts')->with('success', 'บันทึกใบเสร็จ ' . $receiptNumber . ' สำเร็จ!');
    }

    public function index()
    {
        $receipts = Receipt::latest()->get();
        return view('receipts.index', compact('receipts'));
    }
    public function show($id)
{
    $receipt = Receipt::findOrFail($id);
    // ดึงรายการสินค้าทั้งหมดที่เป็นของบิลใบนี้
    $items = ReceiptItem::where('receipt_id', $id)->get();

    return view('receipts.show', compact('receipt', 'items'));
}
}