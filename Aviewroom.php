<?php
session_start();
include("db.php");
include("admin_sidebar.php");

if(!isset($_SESSION['admin'])){
    header("Location: Alogin.php");
    exit;
}

/* 🔥 DELETE LOGIC (same page) */
if(isset($_GET['delete'])){

    $rid = $_GET['delete'];

    mysqli_query($conn,"
        DELETE FROM room 
        WHERE rid='$rid' AND rstatus='available'
    ");

    header("Location: Aviewroom.php?msg=deleted");
    exit;
}

/* 🔥 FETCH ROOMS */
$query = mysqli_query($conn,"SELECT * FROM room");
?>

<div class="content">

<h2>All Rooms 🏨</h2>

<?php
/* 🔥 SUCCESS MESSAGE */
if(isset($_GET['msg'])){
    echo "<p style='color:red; font-weight:bold;'>Room Deleted ✔</p>";
}
?>

<table border="1" cellpadding="10" cellspacing="0">

<tr style="background:#ddd;">
    <th>ID</th>
    <th>Room No</th>
    <th>Type</th>
    <th>Capacity</th>
    <th>Floor</th>
    <th>Status</th>
    <th>Price</th>
    <th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($query)){ ?>

<tr>
    <td><?php echo $row['rid']; ?></td>
    <td><?php echo $row['rno']; ?></td>
    <td><?php echo $row['rtype']; ?></td>
    <td><?php echo $row['rcapacity']; ?></td>
    <td><?php echo $row['rfloor']; ?></td>
    <td><?php echo $row['rstatus']; ?></td>
    <td><?php echo $row['rprice']; ?></td>

    <td>
        <!-- 🔵 UPDATE -->
        <a href="Aupdate.php?rid=<?php echo $row['rid']; ?>">
            <button style="background:blue; color:white;">Update</button>
        </a>

        <!-- 🔴 DELETE -->
        <a href="Aviewroom.php?delete=<?php echo $row['rid']; ?>"
           onclick="return confirm('Delete this room?');">
            <button style="background:red; color:white;">Delete</button>
        </a>
    </td>
</tr>

<?php } ?>

</table>

<br><br>

<!-- 🔥 BACK BUTTON -->
<a href="Aroomdetails.php"
   style="
        display:inline-block;
        padding:10px 20px;
        background:#555;
        color:white;
        text-decoration:none;
        border-radius:5px;
   ">
   ⬅ Back to Room Details
</a>

</div>

</body>
</html>