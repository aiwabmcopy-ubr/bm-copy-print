<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ใบเสร็จ {{ $receipt->receipt_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
            body { background: white; }
        }
    </style>
</head>
<body class="bg-gray-100 p-10">
    <div id="print-area" class="max-w-2xl mx-auto bg-white p-10 shadow-lg border">
        <div class="text-center mb-8">
            <img src="/path/to/your/logo.png" class="h-20 mx-auto mb-2" alt="Logo">
            <h1 class="text-2xl font-bold">บีเอ็มก็อปปี้ปริ้น</h1>
            <p>8 หมู่ 4 ตำบลเขื่อนอุบลรัตน์ อ.อุบลรัตน์ จ.ขอนแก่น</p>
        </div>

        <div class="mb-6 border-t pt-4">
            <p><strong>เลขที่ใบเสร็จ:</strong> {{ $receipt->receipt_number }}</p>
            <p><strong>ลูกค้า:</strong> {{ $receipt->customer_name }}</p>
            <p><strong>ที่อยู่:</strong> {{ $receipt->customer_address }}</p>
        </div>

        <table class="w-full mb-6">
            <tr class="bg-gray-100">
                <th class="p-2 text-left">รายการ</th>
                <th class="p-2 text-right">จำนวน</th>
                <th class="p-2 text-right">ราคา</th>
                <th class="p-2 text-right">รวม</th>
            </tr>
            @foreach($items as $item)
            <tr class="border-b">
                <td class="p-2">{{ $item->item_name }}</td>
                <td class="p-2 text-right">{{ $item->qty }}</td>
                <td class="p-2 text-right">{{ number_format($item->price, 2) }}</td>
                <td class="p-2 text-right">{{ number_format($item->total, 2) }}</td>
            </tr>
            @endforeach
        </table>

        <div class="text-right text-xl font-bold">
            ยอดสุทธิ: {{ number_format($receipt->net_total, 2) }} บาท
        </div>
    </div>

    <div class="text-center mt-6 no-print">
        <button onclick="window.print()" class="bg-green-600 text-white px-6 py-2 rounded shadow">สั่งพิมพ์ใบเสร็จ</button>
        <a href="/receipts" class="text-gray-600 ml-4 underline">กลับหน้าประวัติ</a>
    </div>
</body>
</html>