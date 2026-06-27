<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ประวัติใบเสร็จ - BM COPY PRINT</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-6xl mx-auto bg-white p-8 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-6 text-blue-800">ประวัติใบเสร็จรับเงิน</h1>
        
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-blue-500 text-white text-left">
                    <th class="p-3">เลขที่บิล</th>
                    <th class="p-3">ลูกค้า</th>
                    <th class="p-3">วันที่</th>
                    <th class="p-3 text-right">ยอดสุทธิ</th>
                    <th class="p-3 text-center">จัดการ</th>
                </tr>
            </thead>
            <tbody>
                @foreach($receipts as $receipt)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3 font-semibold">{{ $receipt->receipt_number }}</td>
                    <td class="p-3">{{ $receipt->customer_name }}</td>
                    <td class="p-3">{{ $receipt->created_at->format('d/m/Y') }}</td>
                    <td class="p-3 text-right">{{ number_format($receipt->net_total, 2) }}</td>
                    <td class="p-3 text-center">
                        <a href="/receipts/{{ $receipt->id }}" class="text-blue-600 hover:underline">ดูรายละเอียด</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>