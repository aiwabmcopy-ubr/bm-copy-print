<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>BM COPY PRINT</title>

<style>

body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#f4f6f9;
}

.sidebar{
    position:fixed;
    left:0;
    top:0;
    width:250px;
    height:100vh;
    background:#0066cc;
    color:white;
    padding:20px;
}

.sidebar h2{
    margin-top:0;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px;
    margin-bottom:8px;
    border-radius:8px;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.2);
}

.main{
    margin-left:270px;
    padding:30px;
}

.card{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
    width:220px;
    display:inline-block;
    margin-right:15px;
}

</style>

</head>
<body>

<div class="sidebar">

<h2>BM COPY PRINT</h2>

<a href="{{ url('/') }}">🏠 Dashboard</a>

<a href="{{ url('/customers') }}">
👥 ลูกค้า
</a>

<a href="{{ url('/services') }}">
📋 บริการ
</a>

<a href="{{ url('/receipts') }}">
🧾 ออกใบเสร็จ
</a>

</div>

<div class="main">

<h1>ยินดีต้อนรับสู่ BM COPY PRINT</h1>

<div class="card">
<h3>ลูกค้า</h3>
<h1>0</h1>
</div>

<div class="card">
<h3>ใบเสร็จ</h3>
<h1>0</h1>
</div>

<div class="card">
<h3>ยอดขาย</h3>
<h1>0</h1>
</div>

</div>

</body>
</html>