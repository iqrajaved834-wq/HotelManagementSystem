
<?php
include("db.php");

$mode = $_GET['mode'] ?? 'client';

if($mode == 'admin')
{
    include("admin_sidebar.php");
}
else
{
    include("sidebar.php");
}
?>

<div class="content">

<h2>Service Request</h2>

<form method="POST">

    <!-- 🔥 PHONE INPUT -->
    Phone Number:
    <input type="text"
           name="phone"
           placeholder="03XXXXXXXXX"
           pattern="03[0-9]{9}"
           required><br><br>

    <h3>Select Services</h3>

    <?php
    $services = mysqli_query($conn, "SELECT * FROM service");

    while($row = mysqli_fetch_assoc($services)){
    ?>
        <label>
            <input type="checkbox" name="services[]" value="<?php echo $row['srid']; ?>">
            <?php echo $row['srname']; ?> (Rs. <?php echo $row['srprice']; ?>)
        </label><br>
    <?php } ?>

    <br>

    <button name="submit">Submit Request</button>
</form>

<?php

if(isset($_POST['submit'])){

    $phone = $_POST['phone'];
    $services = $_POST['services'] ?? [];

    // 🔥 1. find customer by phone
    $cust = mysqli_query($conn,
        "SELECT cid FROM customer WHERE cphone='$phone'");

    if(mysqli_num_rows($cust) > 0){

        $c = mysqli_fetch_assoc($cust);
        $cid = $c['cid'];

        // 🔥 2. find latest booking of this customer
        $book = mysqli_query($conn,
            "SELECT bid FROM booking WHERE cid='$cid' ORDER BY bid DESC LIMIT 1");

        if(mysqli_num_rows($book) > 0){

    $b = mysqli_fetch_assoc($book);
    $bid = $b['bid'];

} else {
    echo "<h3 style='color:red;'>No booking found for this customer</h3>";
    exit;
}

        // 🔥 3. insert services
        if(!empty($services)){

    foreach($services as $srid){

        mysqli_query($conn,
        "INSERT INTO serviceusage (bid,srid)
         VALUES ('$bid','$srid')");
    }

}

        echo "<h3 style='color:green;'>Service Request Added ✔</h3>";

    } else {
        echo "<h3 style='color:red;'>Customer not found ✖</h3>";
    }
}

?>

</div>

