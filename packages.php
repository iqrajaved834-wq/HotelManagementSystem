<?php

$conn = mysqli_connect("localhost","root","","hoteldb");

if(!$conn){
    die("DB Connection Failed: " . mysqli_connect_error());
}

?>
<?php

$mode = $_GET['mode'] ?? 'client';

if($mode == "admin"){
    include("admin_sidebar.php");
} else {
    include("sidebar.php");
}
?>

<div class="content">

<h2>Packages & Discounts</h2>

<!-- 🔥 PACKAGES SECTION -->
<h3>Available Packages</h3>

<form method="POST">

<?php
$res = mysqli_query($conn ,"SELECT * FROM packages");

while($row = mysqli_fetch_assoc($res)){
?>

    <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">

        <h3><?php echo $row['pname']; ?></h3>
        <p>Price: <?php echo $row['pprice']; ?> PKR</p>

        <input type="radio" name="pid" value="<?php echo $row['pid']; ?>" required>
        Select Package

    </div>

<?php } ?>

<!-- Phone -->
<h4>Enter Phone Number</h4>
<input type="text"
       name="phone"
       placeholder="03XXXXXXXXX"
       pattern="03[0-9]{9}"
       required><br><br>

<button name="save">Save Package</button>

</form>

<?php

if(isset($_POST['save'])){

    $phone = $_POST['phone'];
    $pid = $_POST['pid'] ?? null;   // 🔥 SAFE FIX

    // 🔥 FIND CUSTOMER
    $cust = mysqli_query($conn,"
        SELECT cid FROM customer WHERE cphone='$phone'
    ");

    if(mysqli_num_rows($cust) == 0){
        echo "<p style='color:red;'>Customer not found</p>";
        exit;
    }

    $c = mysqli_fetch_assoc($cust);
    $cid = $c['cid'];

    // 🔥 FIND LATEST BOOKING
    $book = mysqli_query($conn,"
        SELECT bid FROM booking
        WHERE cid='$cid'
        ORDER BY bid DESC
        LIMIT 1
    ");

    if(mysqli_num_rows($book) > 0){

        $b = mysqli_fetch_assoc($book);
        $bid = $b['bid'];

    } else {
        echo "<p style='color:red;'>No booking found</p>";
        exit;
    }

    // 🔥 UPDATE BOOKING WITH PACKAGE
    if(isset($pid) && $pid != ""){

        mysqli_query($conn,"
            UPDATE booking
            SET pid='$pid'
            WHERE bid='$bid'
        ");

        echo "<h3 style='color:green;'>Package Selected Successfully ✔</h3>";

    } else {
        echo "<p style='color:red;'>No package selected</p>";
    }
}

?>

<hr>

<!-- 🔥 DISCOUNT INFO ONLY -->
<h3>Discount Rules</h3>

<ul>
    <li><b>First Booking Discount:</b> 5% off on room price</li>
    <li><b>Long Stay Discount:</b> 10% off for 3 or more days stay</li>
    <li><b>Repeated Customer Discount:</b> 20% off on room price</li>
</ul>

<p style="color:gray;">
    * Discounts are automatically applied in invoice at checkout time.
</p>

</div>

</body>
</html>