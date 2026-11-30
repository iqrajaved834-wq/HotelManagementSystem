<?php
include("db.php");
include("admin_sidebar.php");
?>

<div class="content">

<h2>Complaints Management 📝</h2>

<?php
// 🔥 UPDATE STATUS (RESOLVE / REJECT)
if(isset($_GET['action']) && isset($_GET['id'])){

    $id = $_GET['id'];
    $action = $_GET['action'];

    mysqli_query($conn,"
        UPDATE complaint
        SET cstatus='$action'
        WHERE cmid='$id'
    ");

    echo "<script>window.location.href='Acomplaint.php';</script>";
}
?>

<table border="1" cellpadding="10" cellspacing="0">

<tr style="background:#ddd;">
    <th>ID</th>
    <th>Customer ID</th>
    <th>Booking ID</th>
    <th>Description</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php
$res = mysqli_query($conn,"SELECT * FROM complaint ORDER BY cmid DESC");

while($row = mysqli_fetch_assoc($res)){
?>

<tr>

    <td><?php echo $row['cmid']; ?></td>
    <td><?php echo $row['cid']; ?></td>
    <td><?php echo $row['bid']; ?></td>
    <td><?php echo $row['cmdescription']; ?></td>

    <!-- 🔥 STATUS COLOR -->
    <td>
        <?php
        if($row['cstatus'] == "Resolved"){
            echo "<span style='color:green;'>Resolved ✔</span>";
        }
        elseif($row['cstatus'] == "Rejected"){
            echo "<span style='color:red;'>Rejected ✖</span>";
        }
        else{
            echo "<span style='color:orange;'>Pending ⏳</span>";
        }
        ?>
    </td>

    <!-- 🔥 ACTION BUTTONS -->
    <td>

        <?php if($row['cstatus'] == "Pending"){ ?>

            <a href="Acomplaint.php?action=Resolved&id=<?php echo $row['cmid']; ?>">
                <button style="background:green; color:white;">Resolve</button>
            </a>

            <a href="Acomplaint.php?action=Rejected&id=<?php echo $row['cmid']; ?>">
                <button style="background:red; color:white;">Reject</button>
            </a>

        <?php } else { ?>

            <span style="color:gray;">No Action</span>

        <?php } ?>

    </td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>