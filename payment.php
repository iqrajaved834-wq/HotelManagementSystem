<?php
include("db.php");
include("sidebar.php");

$bid = $_GET['bid'];
$phone = $_GET['phone'];
?>

<div class="content">

<h2>Payment</h2>

<form method="POST">

    Payment Method:
    <select name="pmethod" required>
        <option value="Cash">Cash</option>
        <option value="Card">Card</option>
        <option value="Online">Online</option>
    </select><br><br>

    Amount:
    <input type="number" name="amount" required><br><br>

    <button name="pay">Pay Now</button>
</form>

<?php

if(isset($_POST['pay'])){

    $pmethod = $_POST['pmethod'];
    $amount = $_POST['amount'];

    // get invoice id
    $inv = mysqli_query($conn,"SELECT inid FROM invoice WHERE bid='$bid'");
    $row = mysqli_fetch_assoc($inv);

    $inid = $row['inid'];

    mysqli_query($conn,"
        INSERT INTO payment (inid,pamount,pmethod,pstatus)
        VALUES ('$inid','$amount','$pmethod','paid')
    ");

    echo "<h3 style='color:green;'>Payment Successful ✔</h3>";

    echo "<a href='receipt.php?bid=$bid'>
            <button>Print Receipt</button>
          </a>";
}

?>

</div>

</body>
</html>