<?php
session_start();
include("db.php");

// 🔥 GET DATA
$rid = $_GET['rid'];
$mode = $_GET['mode'] ?? 'client';

// 🔥 SIDEBAR CONTROL
if($mode == "admin"){
    include("admin_sidebar.php");
} else {
    include("sidebar.php");
}
?>

<div class="content">

<h2>Booking Form 🏨</h2>

<p style="color:blue; font-weight:bold;">
    Fill all information to confirm booking
</p>

<form method="POST">

Name:
<input type="text" name="cname" required><br><br>

Phone:
<input type="text"
       name="cphone"
       placeholder="03XXXXXXXXX"
       pattern="03[0-9]{9}"
       required><br><br>

CNIC:
<input type="text"
       name="ccnic"
       placeholder="12345-1234567-1"
       pattern="[0-9]{5}-[0-9]{7}-[0-9]{1}"
       required><br><br>

Email:
<input type="email"
       name="cemail"
       placeholder="example@gmail.com"
       required><br><br>

Address:
<input type="text" name="caddress" required><br><br>

Check-in:
<input type="date" name="checkin" required><br><br>

Check-out:
<input type="date" name="checkout" required><br><br>

<button name="submit"
        style="padding:10px 20px; background:green; color:white;">
    Confirm Booking
</button>

</form>

<?php

if(isset($_POST['submit'])){

    $cname = $_POST['cname'];
    $cphone = $_POST['cphone'];
    $ccnic = $_POST['ccnic'];
    $cemail = $_POST['cemail'];
    $caddress = $_POST['caddress'];
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];

    // 🔥 CHECK CUSTOMER
    $check = mysqli_query($conn,"
        SELECT cid FROM customer WHERE cphone='$cphone'
    ");

    if(mysqli_num_rows($check) > 0){

        $row = mysqli_fetch_assoc($check);
        $cid = $row['cid'];

    } else {

        mysqli_query($conn,"
            INSERT INTO customer
            (cname,cphone,ccnic,cemail,caddress)
            VALUES
            ('$cname','$cphone','$ccnic','$cemail','$caddress')
        ");

        $cid = mysqli_insert_id($conn);
    }

    // 🔥 INSERT BOOKING
    mysqli_query($conn,"
        INSERT INTO booking
        (cid,rid,bcheckin,bcheckout,bstatus)
        VALUES
        ('$cid','$rid','$checkin','$checkout','confirmed')
    ");

    $bid = mysqli_insert_id($conn);

    // 🔥 UPDATE ROOM
    mysqli_query($conn,"
        UPDATE room SET rstatus='booked'
        WHERE rid='$rid'
    ");

    echo "<h3 style='color:green;'>🎉 Booking Confirmed Successfully!</h3>";

    // 🔥 REDIRECT LOGIC FIXED
    if($mode == "admin"){
        echo "<script>
                setTimeout(function(){
                    window.location.href='Aoptions.php?bid=$bid';
                }, 1500);
              </script>";
    } else {
        echo "<script>
                setTimeout(function(){
                    window.location.href='viewroom.php';
                }, 1500);
              </script>";
    }

    exit;
}
?>

<hr>

<div style="color:#555;">
<b>Note:</b>
<ul>
    <li>Packages can be selected later</li>
    <li>Services can be added during stay</li>
    <li>Invoice generated at checkout</li>
</ul>
</div>

</div>

</body>
</html>