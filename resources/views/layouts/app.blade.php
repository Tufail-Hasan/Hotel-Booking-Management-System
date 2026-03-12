<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Hotel Booking Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
margin:0;
padding:0;
font-family:Arial, Helvetica, sans-serif;
background:#f4f6f9;
}

/* Navbar */
.navbar{
height:60px;
background:#0d6efd;
color:white;
display:flex;
align-items:center;
padding-left:20px;
font-size:20px;
font-weight:bold;
}

/* Layout */
.main{
display:flex;
}

/* Sidebar */
.sidebar{
width:220px;
background:#15ad24;
min-height:calc(100vh - 60px);
padding-top:20px;
}

.sidebar a{
display:block;
color:white;
padding:12px 20px;
text-decoration:none;
font-size:15px;
}

.sidebar a:hover{
background:#34495e;
}

/* Content */
.content{
flex:1;
padding:25px;
background:#ecf0f1;
min-height:calc(100vh - 110px);
}

/* Footer */
.footer{
height:50px;
background:#1a252f;
color:white;
display:flex;
align-items:center;
justify-content:center;
}

</style>

</head>

<body>

<!-- Navbar -->

<div class="navbar">
Hotel Booking Management System
</div>

<div class="main">

<!-- Sidebar -->

<div class="sidebar">

<a href="/rooms">Rooms</a> <a href="/bookings">Bookings</a> <a href="/customers">Customers</a> <a href="/payments">Payments</a> <a href="/availabilitys">Availability</a>

</div>

<!-- Content -->

<div class="content">

@yield('content')

</div>

</div>

<!-- Footer -->

<div class="footer">
© {{ date('Y') }} Hotel Booking Management System
</div>

</body>
</html>
