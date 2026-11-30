<?php
include("db.php");
include("admin_sidebar.php");
?>

<div class="content">

<h2>All Bookings 📋</h2>

<?php
$query = mysqli_query($conn,"
    SELECT 
        b.bid,
        b.bcheckin,
        b.bcheckout,
        b.bstatus,

        c.cname,
        c.cphone,
        c.ccnic,
        c.cemail,

        r.rno,
        r.rtype,
        r.rprice,

        p.pname,
        p.pprice

    FROM booking b
    JOIN customer c ON b.cid = c.cid
    JOIN room r ON b.rid = r.rid
    LEFT JOIN packages p ON b.pid = p.pid

    ORDER BY b.bid DESC
");
?>

<table border="1" cellpadding="10" cellspacing="0">

<tr style="background:#ddd;">
    <th>Booking ID</th>
    <th>Customer</th>
    <th>Phone</th>
    <th>CNIC</th>
    <th>Email</th>

    <th>Room No</th>
    <th>Room Type</th>
    <th>Price</th>

    <th>Check-in</th>
    <th>Check-out</th>
    <th>Status</th>

    <th>Package</th>
</tr>

<?php while($row = mysqli_fetch_assoc($query)){ ?>

<tr>

    <td><?php echo $row['bid']; ?></td>

    <td><?php echo $row['cname']; ?></td>
    <td><?php echo $row['cphone']; ?></td>
    <td><?php echo $row['ccnic']; ?></td>
    <td><?php echo $row['cemail']; ?></td>

    <td><?php echo $row['rno']; ?></td>
    <td><?php echo $row['rtype']; ?></td>
    <td><?php echo $row['rprice']; ?></td>

    <td><?php echo $row['bcheckin']; ?></td>
    <td><?php echo $row['bcheckout']; ?></td>
    <td><?php echo $row['bstatus']; ?></td>

    <td>
        <?php 
            echo $row['pname'] ? $row['pname'] . " (" . $row['pprice'] . ")" : "No Package";
        ?>
    </td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>