<?php
include("db.php");
include("sidebar.php");
?>

<div class="content">

<h2>My Bookings</h2>

<p><b>Enter your phone number to view your bookings</b></p>

<form method="POST">

    <!-- 🔥 Phone input with pattern -->
    <input type="text"
           name="phone"
           placeholder="03XXXXXXXXX"
           pattern="03[0-9]{9}"
           title="Enter valid phone number like 03XXXXXXXXX"
           required>

    <br><br>

    <button name="search">Search</button>
</form>

<?php

if(isset($_POST['search'])){

    $phone = $_POST['phone'];

    $query = "SELECT b.bid, c.cname, c.cphone,
              r.rno, b.bstatus
    FROM booking b
    JOIN customer c ON b.cid = c.cid
    JOIN room r ON b.rid = r.rid
    WHERE c.cphone='$phone'";

    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result) > 0){

        while($row = mysqli_fetch_assoc($result)){
            echo "<hr>";
            echo "<b>Booking ID:</b> ".$row['bid']."<br>";
            echo "<b>Name:</b> ".$row['cname']."<br>";
            echo "<b>Phone:</b> ".$row['cphone']."<br>";
            echo "<b>Room:</b> ".$row['rno']."<br>";
            echo "<b>Status:</b> ".$row['bstatus']."<br>";

            echo "<a href='booking_details.php?bid=".$row['bid']."'>
                    <button>View Receipt</button>
                  </a>";
        }

    } else {
        echo "<p style='color:red;'>No bookings found for this phone number</p>";
    }
}

?>

</div>

</body>
</html>