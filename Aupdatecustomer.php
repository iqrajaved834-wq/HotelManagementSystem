<?php
session_start();
include("db.php");
include("admin_sidebar.php");

if(!isset($_SESSION['admin'])){
    header("Location: Alogin.php");
    exit;
}

if(!isset($_GET['cid'])){
    header("Location: Aviewcustomer.php");
    exit;
}

$cid = $_GET['cid'];

/* FETCH CUSTOMER */
$result = mysqli_query($conn,
"SELECT * FROM customer WHERE cid='$cid'");

if(mysqli_num_rows($result)==0){
    header("Location: Aviewcustomer.php");
    exit;
}

$row = mysqli_fetch_assoc($result);

/* UPDATE CUSTOMER */
if(isset($_POST['update']))
{
    $cname    = $_POST['cname'];
    $cphone   = $_POST['cphone'];
    $ccnic    = $_POST['ccnic'];
    $cemail   = $_POST['cemail'];
    $caddress = $_POST['caddress'];

    /* CHECK DUPLICATES */
    $check = mysqli_query($conn,"
        SELECT *
        FROM customer
        WHERE
        (
            cphone='$cphone'
            OR ccnic='$ccnic'
            OR cemail='$cemail'
        )
        AND cid != '$cid'
    ");

    if(mysqli_num_rows($check) > 0)
    {
        echo "<script>
                alert('Phone, CNIC or Email already exists!');
              </script>";
    }
    else
    {
        mysqli_query($conn,"
            UPDATE customer
            SET
                cname='$cname',
                cphone='$cphone',
                ccnic='$ccnic',
                cemail='$cemail',
                caddress='$caddress'
            WHERE cid='$cid'
        ");

        echo "<script>
                alert('Customer Updated Successfully');
                window.location='Aviewcustomer.php';
              </script>";
    }
}
?>

<div class="content">

<h2>Update Customer 👤</h2>

<form method="POST">

    Name:<br>
    <input type="text"
           name="cname"
           value="<?php echo $row['cname']; ?>"
           required>
    <br><br>

    Phone:<br>
    <input type="text"
           name="cphone"
           value="<?php echo $row['cphone']; ?>"
           pattern="03[0-9]{9}"
           required>
    <br><br>

    CNIC:<br>
    <input type="text"
           name="ccnic"
           value="<?php echo $row['ccnic']; ?>"
           pattern="[0-9]{5}-[0-9]{7}-[0-9]{1}"
           required>
    <br><br>

    Email:<br>
    <input type="email"
           name="cemail"
           value="<?php echo $row['cemail']; ?>"
           required>
    <br><br>

    Address:<br>
    <input type="text"
           name="caddress"
           value="<?php echo $row['caddress']; ?>"
           required>
    <br><br>

    <button name="update"
            style="padding:10px 20px;
                   background:green;
                   color:white;
                   border:none;
                   border-radius:5px;">
        Update Customer
    </button>

</form>

<br><br>

<a href="Aviewcustomer.php"
   style="
        display:inline-block;
        padding:10px 20px;
        background:#555;
        color:white;
        text-decoration:none;
        border-radius:5px;
   ">
   ⬅ Back to Customer List
</a>

</div>

</body>
</html>