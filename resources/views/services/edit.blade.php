<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>แก้ไขบริการ</title>
</head>
<body>

<h1>แก้ไขบริการ</h1>

<form method="POST" action="/services/update/{{ $service->id }}">
@csrf

<p>
ชื่อบริการ<br>
<input type="text" name="service_name"
value="{{ $service->service_name }}">
</p>

<p>
ราคา<br>
<input type="number"
step="0.01"
name="price"
value="{{ $service->price }}">
</p>

<button type="submit">
บันทึก
</button>

</form>

</body>
</html>