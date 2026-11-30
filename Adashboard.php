<?php
session_start();
include("db.php");
include("admin_sidebar.php");

// 🔐 LOGIN CHECK
if(!isset($_SESSION['admin'])){
    header("Location: Alogin.php");
    exit;
}

// 🔥 HOTEL INFO FETCH
$hotelQ = mysqli_query($conn,"SELECT * FROM hotel LIMIT 1");
$hotel = mysqli_fetch_assoc($hotelQ);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <style>
        body{
            font-family: Arial;
            margin:0;
            background:#f2f2f2;
        }

        .header{
            background:#2c3e50;
            color:white;
            padding:15px;
            text-align:center;
            font-size:24px;
        }

        .content{
            padding:30px;
        }

        .box{
            background:white;
            padding:20px;
            border-radius:10px;
            margin-bottom:20px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>

<body>

<div class="header">
    Admin Dashboard 🛠️
</div>

<div class="content">

    <!-- GREETING -->
    <div class="box">
        <h2>Welcome Admin 👋</h2>
        <p>
            You are now logged into the Hotel Management System.
            From here, you can manage rooms, bookings, customers,
            services, and overall hotel operations efficiently.
        </p>

        <p style="color:#2c3e50; font-weight:bold;">
            "Control, Manage & Monitor everything in one place."
        </p>
    </div>

    <!-- HOTEL INFO -->
    <div class="box">
        <h3>🏨 Hotel Information</h3>

        <p><b>Name:</b> <?php echo $hotel['hname']; ?></p>
        <p><b>Address:</b> <?php echo $hotel['haddress']; ?></p>
        <p><b>Phone:</b> <?php echo $hotel['hphone']; ?></p>
        <p><b>Email:</b> <?php echo $hotel['hemail']; ?></p>
    </div>

    <!-- QUICK INFO -->
    <div class="box">
        <h3>📊 Quick Overview</h3>

        <?php
        $rooms = mysqli_query($conn,"SELECT COUNT(*) as total FROM room");
        $bookings = mysqli_query($conn,"SELECT COUNT(*) as total FROM booking");
        $customers = mysqli_query($conn,"SELECT COUNT(*) as total FROM customer");

        $r = mysqli_fetch_assoc($rooms);
        $b = mysqli_fetch_assoc($bookings);
        $c = mysqli_fetch_assoc($customers);
        ?>

        <p><b>Total Rooms:</b> <?php echo $r['total']; ?></p>
        <p><b>Total Bookings:</b> <?php echo $b['total']; ?></p>
        <p><b>Total Customers:</b> <?php echo $c['total']; ?></p>
    </div>

</div>

</body>
</html>