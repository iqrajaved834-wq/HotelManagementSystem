<?php
session_start();
include("db.php");
include("admin_sidebar.php");

$rid = $_GET['rid'];

$res = mysqli_query($conn,"SELECT * FROM room WHERE rid='$rid'");
$row = mysqli_fetch_assoc($res);
?>

<div class="content">

<h2>Update Room</h2>

<form method="POST">

Room No:
<input type="text" name="rno" value="<?php echo $row['rno']; ?>"><br><br>

Type:
<input type="text" name="rtype" value="<?php echo $row['rtype']; ?>"><br><br>

Capacity:
<input type="text" name="rcapacity" value="<?php echo $row['rcapacity']; ?>"><br><br>

Floor:
<input type="number" name="rfloor" value="<?php echo $row['rfloor']; ?>"><br><br>

Status:
<select name="rstatus">
    <option value="available" <?php if($row['rstatus']=="available") echo "selected"; ?>>Available</option>
    <option value="booked" <?php if($row['rstatus']=="booked") echo "selected"; ?>>Booked</option>
    <option value="maintenance" <?php if($row['rstatus']=="maintenance") echo "selected"; ?>>Maintenance</option>
</select><br><br>

Price:
<input type="number" name="rprice" value="<?php echo $row['rprice']; ?>"><br><br>

<button name="update">Update Room</button>

</form>

<br>

<!-- 🔥 BACK BUTTON -->
<a href="Aviewroom.php"
   style="
        display:inline-block;
        padding:10px 20px;
        background:#555;
        color:white;
        text-decoration:none;
        border-radius:5px;
   ">
   ⬅ Back to Rooms
</a>

<?php

if(isset($_POST['update'])){

    $rno = $_POST['rno'];
    $rtype = $_POST['rtype'];
    $rcapacity = $_POST['rcapacity'];
    $rfloor = $_POST['rfloor'];
    $rstatus = $_POST['rstatus'];
    $rprice = $_POST['rprice'];

    mysqli_query($conn,"
        UPDATE room SET
        rno='$rno',
        rtype='$rtype',
        rcapacity='$rcapacity',
        rfloor='$rfloor',
        rstatus='$rstatus',
        rprice='$rprice'
        WHERE rid='$rid'
    ");

    echo "<script>
            alert('Room Updated Successfully');
            window.location.href='Aviewroom.php';
          </script>";
}
?>

</div>
</body>
</html>