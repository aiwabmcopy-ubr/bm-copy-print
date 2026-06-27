<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <title>แก้ไขลูกค้า - BM COPY PRINT</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; max-width: 500px; margin: 40px auto; padding: 20px; background: #f4f4f9; }
        form { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #0ea5e9; color: white; border: none; padding: 12px; width: 100%; border-radius: 6px; cursor: pointer; }
        button:hover { background: #0284c7; }
    </style>
</head>
<body>

    <h1>แก้ไขลูกค้า</h1>

    <form method="POST" action="/customers/{{ $customer->id }}">
        @csrf
        @method('PUT')

        <p>
            ชื่อลูกค้า<br>
            <input type="text" name="name" value="{{ $customer->name }}" required>
        </p>

        <p>
            โทรศัพท์<br>
            <input type="text" name="phone" value="{{ $customer->phone }}">
        </p>

        <p>
            ที่อยู่<br>
            <textarea name="address" rows="3">{{ $customer->address }}</textarea>
        </p>

        <button type="submit">บันทึกการแก้ไข</button>
    </form>

</body>
</html>