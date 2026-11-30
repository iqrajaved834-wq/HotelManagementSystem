<?php
include("db.php");
include("admin_sidebar.php");
?>

<div class="content">

<h2>Add Staff 👨‍🔧</h2>

<form method="POST">

Staff Name:
<input type="text"
       name="sname"
       placeholder="Enter full name"
       required><br><br>

Phone:
<input type="text"
       name="sphone"
       placeholder="03XXXXXXXXX"
       pattern="03[0-9]{9}"
       required><br><br>

CNIC:
<input type="text"
       name="scnic"
       placeholder="12345-1234567-1"
       pattern="[0-9]{5}-[0-9]{7}-[0-9]{1}"
       required><br><br>

Email:
<input type="email"
       name="semail"
       placeholder="example@gmail.com"
       required><br><br>

Address:
<input type="text"
       name="saddress"
       placeholder="Enter full address"
       required><br><br>

Salary:
<input type="number"
       name="salary"
       placeholder="Enter salary amount"
       required><br><br>

Hire Date:
<input type="date"
       name="shiredate"
       required><br><br>

<button name="add"
        style="padding:10px 20px; background:green; color:white;">
    Add Staff
</button>

</form>

<?php

if(isset($_POST['add'])){

    $sname = $_POST['sname'];
    $sphone = $_POST['sphone'];
    $scnic = $_POST['scnic'];
    $semail = $_POST['semail'];
    $saddress = $_POST['saddress'];
    $salary = $_POST['salary'];
    $shiredate = $_POST['shiredate'];

    mysqli_query($conn,"
        INSERT INTO staff 
        (hid, sname, sphone, scnic, semail, saddress, salary, shiredate)
        VALUES 
        (1, '$sname', '$sphone', '$scnic', '$semail', '$saddress', '$salary', '$shiredate')
    ");

    echo "<h3 style='color:green;'>Staff Added Successfully ✔</h3>";
}
?>

<hr>

<h3>All Staff Members</h3>

<table border="1" cellpadding="10">

<tr style="background:#ddd;">
    <th>ID</th>
    <th>Name</th>
    <th>Phone</th>
    <th>CNIC</th>
    <th>Email</th>
    <th>Salary</th>
    <th>Hire Date</th>
</tr>

<?php
$res = mysqli_query($conn,"SELECT * FROM staff");

while($row = mysqli_fetch_assoc($res)){
?>

<tr>
    <td><?php echo $row['sid']; ?></td>
    <td><?php echo $row['sname']; ?></td>
    <td><?php echo $row['sphone']; ?></td>
    <td><?php echo $row['scnic']; ?></td>
    <td><?php echo $row['semail']; ?></td>
    <td><?php echo $row['salary']; ?></td>
    <td><?php echo $row['shiredate']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>