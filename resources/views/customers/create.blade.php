<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มลูกค้า</title>
    <style>
        body { font-family: Arial; max-width: 500px; margin: 40px auto; padding: 20px; background: #f4f4f9; }
        form { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #0066cc; color: white; border: none; padding: 12px; width: 100%; border-radius: 6px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>เพิ่มลูกค้าใหม่</h1>
    <form method="POST" action="/customers">
        @csrf
        <label>ชื่อลูกค้า</label>
        <input type="text" name="name" required>
        <label>โทรศัพท์</label>
        <input type="text" name="phone">
        <label>ที่อยู่</label>
        <textarea name="address" rows="3"></textarea>
        <button type="submit">บันทึกลูกค้า</button>
    </form>
</body>
</html>