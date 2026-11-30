<?php
include("db.php");
include("admin_sidebar.php");
?>

<div class="content">

<h2>Add Packages 📦</h2>

<!-- 🔥 PACKAGE FORM -->
<form method="POST">

Package Name:
<input type="text"
       name="pname"
       placeholder="e.g. Standard, Deluxe, Premium"
       required><br><br>

Package Price:
<input type="number"
       name="pprice"
       placeholder="Enter package price"
       required><br><br>

<button name="add"
        style="padding:10px 20px; background:green; color:white;">
    Add Package
</button>

</form>

<?php

// 🔥 INSERT PACKAGE
if(isset($_POST['add'])){

    $pname = $_POST['pname'];
    $pprice = $_POST['pprice'];

    mysqli_query($conn,"
        INSERT INTO packages (pname, pprice)
        VALUES ('$pname', '$pprice')
    ");

    echo "<p style='color:green;'>Package Added Successfully ✔</p>";

    // 🔥 AUTO REFRESH TO SHOW UPDATED DATA
    echo "<script>
            window.location.href='Addpackages.php';
          </script>";
    exit;
}
?>

<hr>

<!-- 🔥 PACKAGES TABLE -->
<h3>All Packages</h3>

<table border="1" cellpadding="10" cellspacing="0">

<tr style="background:#ddd;">
    <th>ID</th>
    <th>Package Name</th>
    <th>Price</th>
</tr>

<?php
$res = mysqli_query($conn,"SELECT * FROM packages ORDER BY pid DESC");

while($row = mysqli_fetch_assoc($res)){
?>

<tr>
    <td><?php echo $row['pid']; ?></td>
    <td><?php echo $row['pname']; ?></td>
    <td><?php echo $row['pprice']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>