<?php
include("db.php");
include("admin_sidebar.php");
?>

<div class="content">

<h2>Service Management 🛎️</h2>

<!-- 🔥 SERVICE FORM -->
<form method="POST">

Service Name:
<input type="text" name="srname" required><br><br>

Service Price:
<input type="number" name="srprice" required><br><br>

Select Staff:
<select name="sid" required>
    <option value="">-- Select Staff --</option>

    <?php
    $staff = mysqli_query($conn,"SELECT * FROM staff");
    while($s = mysqli_fetch_assoc($staff)){
    ?>
        <option value="<?php echo $s['sid']; ?>">
            <?php echo $s['sname']; ?> (ID: <?php echo $s['sid']; ?>)
        </option>
    <?php } ?>
</select><br><br>

Booking ID:
<input type="number" name="bid" placeholder="Enter Booking ID" required><br><br>

<button name="add"
        style="padding:10px 20px; background:green; color:white;">
    Add Service
</button>

</form>

<?php

// 🔥 INSERT LOGIC
if(isset($_POST['add'])){

    $srname = $_POST['srname'];
    $srprice = $_POST['srprice'];
    $sid = $_POST['sid'];
    $bid = $_POST['bid'];

    // insert service
    mysqli_query($conn,"
        INSERT INTO service (hid, srname, srprice)
        VALUES (1, '$srname', '$srprice')
    ");

    $srid = mysqli_insert_id($conn);

    // link in serviceusage
    mysqli_query($conn,"
        INSERT INTO serviceusage (bid, srid, sid)
        VALUES ('$bid', '$srid', '$sid')
    ");

    echo "<p style='color:green;'>Service Added Successfully ✔</p>";

    // 🔥 AUTO REFRESH TO SHOW NEW DATA
    echo "<script>
            window.location.href='Aservices.php';
          </script>";
    exit;
}
?>

<hr>

<!-- 🔥 SERVICES TABLE -->
<h3>All Services</h3>

<table border="1" cellpadding="10" cellspacing="0">

<tr style="background:#ddd;">
    <th>ID</th>
    <th>Service Name</th>
    <th>Price</th>
</tr>

<?php
$res = mysqli_query($conn,"SELECT * FROM service ORDER BY srid DESC");

while($row = mysqli_fetch_assoc($res)){
?>

<tr>
    <td><?php echo $row['srid']; ?></td>
    <td><?php echo $row['srname']; ?></td>
    <td><?php echo $row['srprice']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>