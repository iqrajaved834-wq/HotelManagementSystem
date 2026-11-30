<?php
include("db.php");
include("sidebar.php");
?>

<div class="content">

<h2>Submit Complaint</h2>

<p style="color:blue; font-weight:bold;">
    Enter your email and write your complaint
</p>

<form method="POST">

    Email:
    <input type="email"
           name="email"
           placeholder="example@gmail.com"
           required><br><br>

    Complaint:
    <textarea name="complaint"
              placeholder="Write your complaint here..."
              rows="5"
              cols="40"
              required></textarea><br><br>

    <button name="submit">Submit Complaint</button>

</form>

<?php

if(isset($_POST['submit'])){

    $email = $_POST['email'];
    $text  = $_POST['complaint'];

    /* 🔥 FIND CUSTOMER */
    $cust = mysqli_query($conn,"
        SELECT cid FROM customer
        WHERE cemail='$email'
    ");

    if(mysqli_num_rows($cust) == 0){
        echo "<p style='color:red;'>No customer found with this email</p>";
        exit;
    }

    $c = mysqli_fetch_assoc($cust);
    $cid = $c['cid'];

    /* 🔥 FIND LATEST BOOKING */
    $book = mysqli_query($conn,"
        SELECT bid FROM booking
        WHERE cid='$cid'
        ORDER BY bid DESC
        LIMIT 1
    ");

    if(mysqli_num_rows($book) == 0){
        echo "<p style='color:red;'>No booking found for this customer</p>";
        exit;
    }

    $b = mysqli_fetch_assoc($book);
    $bid = $b['bid'];

    /* 🔥 INSERT COMPLAINT */
    mysqli_query($conn,"
        INSERT INTO complaint
        (cid, bid, cmdescription, cstatus)
        VALUES
        ('$cid','$bid','$text','Pending')
    ");

    echo "<h3 style='color:green;'>Complaint Submitted Successfully ✔</h3>";
}

?>

</div>

</body>
</html>