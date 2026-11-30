<?php 
include("db.php");

$mode = $_GET['mode'] ?? 'client';

if($mode == "admin"){
    include("admin_sidebar.php");
} else {
    include("sidebar.php");
}
?>

<div class="content">

<h2>Available Rooms 🏨</h2>

<?php
$query = "SELECT * FROM room WHERE rstatus='available'";
$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)){
?>

<div style="border:1px solid #ccc; padding:10px; margin:10px;">

    <p><b>Room No:</b> <?php echo $row['rno']; ?></p>
    <p><b>Type:</b> <?php echo $row['rtype']; ?></p>
    <p><b>Price:</b> <?php echo $row['rprice']; ?></p>

    <!-- 🔥 MODE SAFE BOOK BUTTON -->
    <a href="bookingform.php?rid=<?php echo $row['rid']; ?>&mode=<?php echo $mode; ?>">
        <button style="padding:8px 15px; background:green; color:white; border:none;">
            Book
        </button>
    </a>

</div>

<?php } ?>

</div>

</body>
</html>