<!DOCTYPE html>
<html>
<head>
<title>Client Dashboard</title>

<style>

body {
    margin:0;
    font-family: Arial;
}

/* SIDEBAR */
.sidebar {
    width:220px;
    height:100vh;
    background:#2c3e50;
    position:fixed;
    left:0;
    top:0;
    padding-top:20px;
}

.sidebar h2 {
    color:white;
    text-align:center;
}

.sidebar a {
    display:block;
    color:white;
    padding:12px;
    text-decoration:none;
}

.sidebar a:hover {
    background:#34495e;
}

/* CONTENT */
.content {
    margin-left:230px;
    padding:20px;
}

/* EXIT BUTTON */
.exit {
    position:absolute;
    bottom:20px;
    width:100%;
}

.exit a {
    background:#e74c3c;
    text-align:center;
}

.exit a:hover {
    background:#c0392b;
}

</style>

</head>

<body>

<div class="sidebar">

    <h2>Client Menu</h2>

    <a href="cdashboard.php">Dashboard</a>
    <a href="viewroom.php">View Rooms</a>
    <a href="mybookings.php">My Bookings</a>
    <a href="packages.php">Packages</a>
    <a href="servicerequest.php">Services</a>
    <a href="invoice.php">Invoice</a>
    <a href="complaint.php">Complaint</a>

    <!-- EXIT -->
    <div class="exit">
        <a href="index.php">Exit</a>
    </div>

</div>