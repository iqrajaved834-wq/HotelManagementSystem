<?php
session_start();
include("db.php");
include("admin_sidebar.php");

if(!isset($_SESSION['admin'])){
    header("Location: Alogin.php");
    exit;
}

$success = false;

if(isset($_POST['add'])){

    $rno = $_POST['rno'];
    $rtype = $_POST['rtype'];
    $rcapacity = $_POST['rcapacity'];
    $rfloor = $_POST['rfloor'];
    $rprice = $_POST['rprice'];

    $query = "INSERT INTO room
    (hid, rno, rtype, rcapacity, rfloor, rstatus, rprice)
    VALUES
    (1,'$rno','$rtype','$rcapacity','$rfloor','available','$rprice')";

    if(mysqli_query($conn,$query)){
        $success = true;
    } else {
        echo "<p style='color:red;'>Error adding room</p>";
    }
}
?>

<div class="content">

<h2>Add New Room</h2>

<form method="POST">

Room No:
<input type="text" name="rno" required><br><br>

Type:
<input type="text" name="rtype" required><br><br>

Capacity:
<input type="text" name="rcapacity" required><br><br>

Floor:
<input type="number" name="rfloor" required><br><br>

Price:
<input type="number" name="rprice" required><br><br>

<button name="add">Add Room</button>

</form>

<?php if($success){ ?>

    <br><br>

    <p style="color:green; font-weight:bold;">
        ✔ Room Added Successfully
    </p>

    <p style="color:blue;">
        👉 Go to View Rooms to see the new addition
    </p>

    <a href="Aviewroom.php"
       style="
            display:inline-block;
            padding:10px 15px;
            background:green;
            color:white;
            text-decoration:none;
            border-radius:5px;
       ">
       View Rooms
    </a>

    <br><br>

    <a href="Aviewroom.php"
       style="
            display:inline-block;
            padding:10px 15px;
            background:#555;
            color:white;
            text-decoration:none;
            border-radius:5px;
       ">
       ⬅ Back to View Rooms
    </a>

<?php } ?>

</div>

</body>
</html>