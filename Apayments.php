<?php
include("db.php");
include("admin_sidebar.php");
?>

<div class="content">

<h2>Payment Records 💳</h2>

<?php
$query = mysqli_query($conn,"
    SELECT 
        pay.pid,
        pay.pamount,
        pay.pmethod,
        pay.pdate,
        pay.pstatus,

        inv.inid,
        inv.grandtotal,

        b.bid,

        c.cname,
        c.cphone

    FROM payment pay
    JOIN invoice inv ON pay.inid = inv.inid
    JOIN booking b ON inv.bid = b.bid
    JOIN customer c ON b.cid = c.cid

    ORDER BY pay.pid DESC
");
?>

<table border="1" cellpadding="10" cellspacing="0">

<tr style="background:#ddd;">
    <th>Payment ID</th>
    <th>Customer Name</th>
    <th>Phone</th>
    <th>Booking ID</th>
    <th>Invoice ID</th>
    <th>Amount</th>
    <th>Method</th>
    <th>Date</th>
    <th>Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($query)){ ?>

<tr>

    <td><?php echo $row['pid']; ?></td>
    <td><?php echo $row['cname']; ?></td>
    <td><?php echo $row['cphone']; ?></td>
    <td><?php echo $row['bid']; ?></td>
    <td><?php echo $row['inid']; ?></td>

    <td><?php echo $row['pamount']; ?></td>
    <td><?php echo $row['pmethod']; ?></td>
    <td><?php echo $row['pdate']; ?></td>

    <td>
        <?php 
        if($row['pstatus'] == "paid"){
            echo "<span style='color:green;'>Paid ✔</span>";
        } else {
            echo "<span style='color:red;'>Pending ⏳</span>";
        }
        ?>
    </td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>