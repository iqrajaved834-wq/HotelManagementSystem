<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['admin'])){
    header("Location: Alogin.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>

    <style>
        body{
            margin:0;
            font-family:Arial;
            background:#f4f4f4;
        }

        .sidebar{
            width:220px;
            height:100vh;
            background:#2c3e50;
            position:fixed;
            left:0;
            top:0;
            padding-top:20px;
        }

        .sidebar h2{
            color:white;
            text-align:center;
            margin-bottom:20px;
        }

        .sidebar a{
            display:block;
            color:white;
            padding:12px;
            text-decoration:none;
        }

        .sidebar a:hover{
            background:#34495e;
        }

        .content{
            margin-left:230px;
            padding:20px;
        }

        .bottom-box{
            position:absolute;
            bottom:20px;
            width:100%;
            text-align:center;
        }

        .btn{
            display:block;
            margin:8px 15px;
            padding:10px;
            color:white;
            text-decoration:none;
            border-radius:5px;
        }

        .exit{
            background:red;
        }
    </style>

</head>

<body>

<div class="sidebar">

    <h2>Admin Panel</h2>

    <a href="Adashboard.php">Dashboard</a>
    <a href="adduser.php">Add User</a>

    <a href="Aroomdetails.php">Room Details</a>
    <a href="Acustomer.php">Customer Details</a>
    <a href="Aviewbooking.php">Bookings</a>
    <a href="Apayments.php">Payments</a>
    <a href="Astaff.php">Add/ View Staff</a>
    <a href="Aservices.php">Add/ View Services</a>
    <a href="Addpackages.php">Add/ View Packages</a>
    <a href="Acomplaint.php">Complaints</a>

    <!-- 🔥 LOGOUT + EXIT -->
    <div class="bottom-box">

        <!-- simple exit like client -->
        <a class="btn exit" href="Alogin.php">
            Logout & Exit
        </a>

    </div>

</div>

</body>
</html>