<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ลูกค้า - BM COPY PRINT</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: #f1f5f9; padding: 20px; }
        .container { max-width: 1000px; margin: auto; }
        .header { background: linear-gradient(135deg, #0ea5e9, #0284c7); color: white; padding: 20px; border-radius: 12px; margin-bottom: 20px; }
        .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background: #0284c7; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #e5e7eb; }
        .btn { background: #0ea5e9; color: white; padding: 10px 16px; text-decoration: none; border-radius: 8px; display: inline-block; }
        .btn-edit { color: #f59e0b; font-weight: bold; text-decoration: none; }
        .btn-delete { color: #ef4444; font-weight: bold; border: none; background: none; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>BM COPY PRINT</h1>
            <p>ระบบจัดการลูกค้า</p>
        </div>
        <div class="card">
            <a href="/customers/create" class="btn">เพิ่มลูกค้า</a>
            <table>
                <tr>
                    <th>รหัส</th><th>ชื่อ</th><th>โทรศัพท์</th><th>ที่อยู่</th><th>จัดการ</th>
                </tr>
                @foreach($customers as $customer)
                <tr>
                    <td>{{ $customer->customer_code }}</td>
                    <td>{{ $customer->name }}</td>
                    <td>{{ $customer->phone }}</td>
                    <td>{{ $customer->address }}</td>
                    <td>
                        <a class="btn-edit" href="/customers/{{ $customer->id }}/edit">✏️ แก้ไข</a> | 
                        <form action="/customers/{{ $customer->id }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-delete" onclick="return confirm('ลบลูกค้านี้ ?')">🗑️ ลบ</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>
</body>
</html>