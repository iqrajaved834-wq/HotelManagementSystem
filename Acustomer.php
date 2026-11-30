<?php
session_start();
include("db.php");
include("admin_sidebar.php");

if(!isset($_SESSION['admin'])){
    header("Location: Alogin.php");
    exit;
}
?>

<div class="content">

<h2>Customer Management 👥</h2>

<!-- 🔥 MAIN ACTION BUTTONS -->
<a href="Aviewcustomer.php">
    <button style="padding:10px 15px;">View Customers</button>
</a>

<a href="viewroom.php?mode=admin">
    <button style="padding:10px 15px;">Add Customer / Booking</button>
</a>

<a href="invoice.php?mode=admin">
    <button style="padding:10px 15px;">Generate Invoice</button>
</a>

<hr>

<h3>Post Booking Actions 🛎️</h3>

<p style="color:gray;">
    Use these options to manage services and packages for booked customers.
</p>

<!-- 🔥 SERVICE REQUEST (CLIENT FORM USED BY ADMIN) -->
<a href="servicerequest.php?mode=admin">
    <button style="padding:10px 15px; background:#3498db; color:white;">
        Add Services (Service Request)
    </button>
</a>

<!-- 🔥 PACKAGE ASSIGN (CLIENT FORM USED BY ADMIN) -->
<a href="packages.php?mode=admin">
    <button style="padding:10px 15px; background:#9b59b6; color:white;">
        Assign Package
    </button>
</a>

</div>

</body>
</html>