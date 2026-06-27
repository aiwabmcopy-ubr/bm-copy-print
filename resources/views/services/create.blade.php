<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>เพิ่มบริการ</title>
</head>
<body>

<h1>เพิ่มบริการ</h1>

<form method="POST" action="/services/store">
@csrf

<p>
ชื่อบริการ<br>
<input type="text" name="service_name">
</p>

<p>
ราคา<br>
<input type="number" step="0.01" name="price">
</p>

<button type="submit">
บันทึก
</button>

</form>

</body>
</html>