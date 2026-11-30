<?php
include("db.php");

// 🔥 MODE DETECT
$mode = $_GET['mode'] ?? 'client';

if($mode == "admin"){
    include("admin_sidebar.php");
} else {
    include("sidebar.php");
}
?>

<div class="content">

<h2>Final Invoice 🧾</h2>

<form method="POST">

    Phone Number:
    <input type="text"
           name="phone"
           placeholder="03XXXXXXXXX"
           pattern="03[0-9]{9}"
           required>

    <button name="search">Generate Invoice</button>
</form>

<?php

if(isset($_POST['search'])){

    $phone = $_POST['phone'];

    $query = "SELECT b.bid, b.cid, b.bcheckin, b.bcheckout,
                     c.cname,
                     r.rno, r.rprice,
                     p.pprice
              FROM booking b
              JOIN customer c ON b.cid = c.cid
              JOIN room r ON b.rid = r.rid
              LEFT JOIN packages p ON b.pid = p.pid
              WHERE c.cphone='$phone'
              ORDER BY b.bid DESC
              LIMIT 1";

    $res = mysqli_query($conn,$query);

    if(mysqli_num_rows($res) == 0){
        echo "<p style='color:red;'>No booking found</p>";
        exit;
    }

    $row = mysqli_fetch_assoc($res);

    $bid = $row['bid'];
    $cid = $row['cid'];

    $today = date('Y-m-d');

    if($today < $row['bcheckout']){
        echo "<h3 style='color:red;'>Invoice available after checkout date: {$row['bcheckout']}</h3>";
        exit;
    }

    $room = $row['rprice'];

    $serviceQ = mysqli_query($conn,"
        SELECT SUM(s.srprice) as total
        FROM serviceusage su
        JOIN service s ON su.srid = s.srid
        WHERE su.bid='$bid'
    ");

    $service = mysqli_fetch_assoc($serviceQ);
    $service_total = $service['total'] ?? 0;

    $package = $row['pprice'] ?? 0;

    $tax = ($room + $service_total + $package) * 0.10;

    $discount = 0;

    $countQ = mysqli_query($conn,"
        SELECT COUNT(*) as total
        FROM booking
        WHERE cid='$cid'
    ");

    $count = mysqli_fetch_assoc($countQ);
    $totalBookings = $count['total'];

    if($totalBookings == 1){
        $discount += ($room * 0.05);
    }

    if($totalBookings > 1){
        $discount += ($room * 0.20);
    }

    $days = (strtotime($row['bcheckout']) - strtotime($row['bcheckin'])) / 86400;

    if($days >= 3){
        $discount += ($room * 0.10);
    }

    $grand = ($room + $service_total + $package + $tax) - $discount;

?>

<hr>

<h3>Invoice Details</h3>

<p><b>Name:</b> <?php echo $row['cname']; ?></p>
<p><b>Phone:</b> <?php echo $phone; ?></p>
<p><b>Room:</b> <?php echo $row['rno']; ?></p>

<hr>

<p><b>Room Charges:</b> <?php echo $room; ?> PKR</p>
<p><b>Service Charges:</b> <?php echo $service_total; ?> PKR</p>
<p><b>Package Charges:</b> <?php echo $package; ?> PKR</p>
<p><b>Tax (10%):</b> <?php echo $tax; ?> PKR</p>
<p><b>Discount:</b> <?php echo $discount; ?> PKR</p>

<hr>

<h2>Grand Total: <?php echo $grand; ?> PKR</h2>

<!-- PAYMENT -->
<a href="payment.php?bid=<?php echo $bid; ?>&phone=<?php echo $phone; ?>&mode=<?php echo $mode; ?>">
    <button style="padding:10px 20px; background:green; color:white;">
        Proceed to Payment
    </button>
</a>

<br><br>

<button onclick="window.print()">Print Invoice</button>

<?php } ?>

</div>

</body>
</html>