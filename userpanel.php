```php id="f3mk9g"
<?php
session_start();

if(!isset($_SESSION['uid'])){
    header("Location: ulogin.php");
    exit;
}

$permissions = explode(",", $_SESSION['permissions']);
?>

<!DOCTYPE html>
<html>
<head>

<title>User Panel</title>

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

<h2>
<?php echo $_SESSION['role']; ?> Panel
</h2>

<a href="userpanel.php">Dashboard</a>

<?php if(in_array("rooms",$permissions)){ ?>
<a href="Aroomdetails.php">Room Details</a>
<?php } ?>

<?php if(in_array("customer",$permissions)){ ?>
<a href="Acustomer.php">Customer Details</a>
<?php } ?>

<?php if(in_array("booking",$permissions)){ ?>
<a href="Aviewbooking.php">Bookings</a>
<?php } ?>

<?php if(in_array("payments",$permissions)){ ?>
<a href="Apayments.php">Payments</a>
<?php } ?>

<?php if(in_array("services",$permissions)){ ?>
<a href="Aservices.php">Services</a>
<?php } ?>

<?php if(in_array("packages",$permissions)){ ?>
<a href="Addpackages.php">Packages</a>
<?php } ?>

<div class="bottom-box">

<a class="btn exit" href="logout.php">
Logout
</a>

</div>

</div>

<div class="content">

<h1>
Welcome
<?php echo $_SESSION['uname']; ?>
</h1>

<p>
Role:
<?php echo $_SESSION['role']; ?>
</p>

</div>

</body>
</html>
```
