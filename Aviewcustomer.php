<?php
session_start();
include("db.php");

/* Sidebar */
if(isset($_SESSION['admin'])){
    include("admin_sidebar.php");
}
elseif(isset($_SESSION['uid'])){
    include("usersidebar.php");
}
else{
    header("Location: Alogin.php");
    exit;
}

/* DELETE CUSTOMER */
if(isset($_GET['delete']))
{
    $cid = $_GET['delete'];

    mysqli_query($conn,"
        DELETE FROM customer
        WHERE cid='$cid'
    ");

    header("Location: Aviewcustomer.php?msg=deleted");
    exit;
}

/* FETCH CUSTOMERS */
$query = mysqli_query($conn,"
    SELECT c.*, b.bid
    FROM customer c
    LEFT JOIN booking b
    ON c.cid = b.cid
");
?>

<div class="content">

<h2>All Customers 👥</h2>

<?php
if(isset($_GET['msg']))
{
    echo "
    <p style='color:green;font-weight:bold;'>
        Customer Deleted Successfully ✔
    </p>";
}
?>

<table border="1" cellpadding="10" cellspacing="0">

<tr style="background:#ddd;">
    <th>Name</th>
    <th>Phone</th>
    <th>CNIC</th>
    <th>Email</th>
    <th>Address</th>
    <th>Booking ID</th>
    <th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($query)){ ?>

<tr>

    <td><?php echo $row['cname']; ?></td>
    <td><?php echo $row['cphone']; ?></td>
    <td><?php echo $row['ccnic']; ?></td>
    <td><?php echo $row['cemail']; ?></td>
    <td><?php echo $row['caddress']; ?></td>

    <td>
        <?php
        echo $row['bid'] ? $row['bid'] : 'No Booking';
        ?>
    </td>

    <td>

        <!-- UPDATE -->
        <a href="Aupdatecustomer.php?cid=<?php echo $row['cid']; ?>"
           title="Update Customer"
           style="text-decoration:none;font-size:24px;">
           🔄
        </a>

        &nbsp;&nbsp;&nbsp;

        <!-- DELETE -->
        <a href="Aviewcustomer.php?delete=<?php echo $row['cid']; ?>"
           onclick="return confirm('Delete this customer?');"
           title="Delete Customer"
           style="text-decoration:none;font-size:24px;">
           🗑️
        </a>

    </td>

</tr>

<?php } ?>

</table>

<br><br>

<a href="Acustomer.php"
   style="
        display:inline-block;
        padding:10px 20px;
        background:#555;
        color:white;
        text-decoration:none;
        border-radius:5px;
   ">
   ⬅ Back to Customer Menu
</a>

</div>

</body>
</html>