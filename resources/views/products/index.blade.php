<!DOCTYPE html>
<html>
<head>
    <title>รายการสินค้า</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-10">
    <h1 class="text-2xl font-bold mb-4">รายการสินค้า/บริการ</h1>
    <table class="w-full border">
        <tr class="bg-blue-500 text-white">
            <th class="p-2">ชื่อสินค้า</th>
            <th class="p-2">ราคา</th>
        </tr>
        @foreach($products as $product)
        <tr class="border-b">
            <td class="p-2">{{ $product->name }}</td>
            <td class="p-2">{{ $product->price }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>