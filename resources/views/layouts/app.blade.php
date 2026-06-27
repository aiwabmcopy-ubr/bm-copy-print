<!DOCTYPE html>
<html lang="th">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>BM COPY PRINT</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.sidebar{
    width:250px;
    min-height:100vh;
    background:linear-gradient(180deg,#003366,#0055cc);
}

.sidebar a{
    color:white;
    text-decoration:none;
    display:block;
    padding:12px 15px;
    border-radius:10px;
    margin-bottom:8px;
}

.sidebar a:hover{
    background:rgba(255,255,255,.15);
}

.logo-box{
    text-align:center;
    padding:20px;
    border-bottom:1px solid rgba(255,255,255,.2);
}

.content{
    flex:1;
    padding:25px;
}

</style>

</head>

<body>

<div class="d-flex">

    <!-- Sidebar -->

    <div class="sidebar">

        <div class="logo-box">

            <h3 class="text-white fw-bold">
                BM COPY PRINT
            </h3>

            <small class="text-light">
                ระบบบริหารร้าน
            </small>

        </div>

        <div class="p-3">

            <a href="/">
                🏠 หน้าหลัก
            </a>

            <a href="/customers">
                👥 ลูกค้า
            </a>

            <a href="/services">
                📋 บริการ
            </a>

            <a href="/receipts">
                🧾 ใบเสร็จ
            </a>

        </div>

    </div>

    <!-- Content -->

    <div class="content">

        @yield('content')

    </div>

</div>

</body>

</html>