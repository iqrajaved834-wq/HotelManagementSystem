<?php
$permissions = explode(",", $_SESSION['permissions']);
$role = $_SESSION['role'];
?>

<div class="sidebar">

<h2><?php echo ucfirst($role); ?> Panel</h2>

<?php if($role == "admin" || $role == "user"){ ?>

<a href="userpanel.php">Dashboard</a>

<?php } ?>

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
<a class="btn exit" href="Alogin.php">Logout</a>
</div>

</div>