<?php
session_start();
include("db.php");
include("admin_sidebar.php");

$bid = $_GET['bid'];
?>

<div class="content">

<h2>Next Steps ⚙️</h2>

<p>Booking completed successfully. What would you like to do next?</p>

<a href="servicerequest.php?bid=<?php echo $bid; ?>&mode=admin">
    <button style="padding:15px; margin:10px;">
        Add Services
    </button>
</a>

<a href="packages.php?bid=<?php echo $bid; ?>&mode=admin">
    <button style="padding:15px; margin:10px;">Select Package</button>
</a>

<br><br>

<a href="Acustomer.php">
    <button style="padding:10px; background:gray; color:white;">
        Skip for Now
    </button>
</a>

</div>