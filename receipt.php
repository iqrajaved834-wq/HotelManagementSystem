<?php
include("db.php");
include("sidebar.php");

$bid = $_GET['bid'];

// booking + customer + room + payment
$query = "SELECT b.bid, c.cname, c.cphone,
          r.rno, r.rprice,
          p.pamount, p.pmethod, p.pstatus
FROM booking b
JOIN customer c ON b.cid = c.cid
JOIN room r ON b.rid = r.rid
JOIN payment p ON p.inid = p.inid
WHERE b.bid='$bid'";

$result = mysqli_query($conn,$query);
$row = mysqli_fetch_assoc($result);
?>

<div class="content">

<h2>Receipt</h2>

<p><b>Booking ID:</b> <?php echo $row['bid']; ?></p>
<p><b>Name:</b> <?php echo $row['cname']; ?></p>
<p><b>Phone:</b> <?php echo $row['cphone']; ?></p>
<p><b>Room No:</b> <?php echo $row['rno']; ?></p>

<hr>

<p><b>Room Price:</b> <?php echo $row['rprice']; ?></p>
<p><b>Payment Method:</b> <?php echo $row['pmethod']; ?></p>
<p><b>Payment Status:</b> <?php echo $row['pstatus']; ?></p>

<hr>

<h3>THANK YOU FOR YOUR BOOKING</h3>

<button onclick="window.print()">
    Print Receipt
</button>

</div>

</body>
</html>