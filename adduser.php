<?php
session_start();
include("db.php");
include("admin_sidebar.php");

/* =========================
   DELETE USER
========================= */
if(isset($_GET['delete']))
{
    $uid = $_GET['delete'];

    mysqli_query($conn,"
        DELETE FROM users
        WHERE uid='$uid'
    ");

    header("Location: adduser.php?msg=deleted");
    exit;
}

/* =========================
   EDIT MODE
========================= */
$edit = false;

$uid = "";
$uname = "";
$uemail = "";
$upass = "";
$role = "";
$permissions = [];

if(isset($_GET['edit']))
{
    $edit = true;

    $uid = $_GET['edit'];

    $res = mysqli_query($conn,"
        SELECT *
        FROM users
        WHERE uid='$uid'
    ");

    $user = mysqli_fetch_assoc($res);

    $uname = $user['uname'];
    $uemail = $user['uemail'];
    $upass = $user['upass'];
    $role = $user['role'];

    $permissions = explode(",", $user['permissions']);
}

/* =========================
   UPDATE USER
========================= */
if(isset($_POST['update']))
{
    $uid = $_POST['uid'];
    $uname = $_POST['uname'];
    $uemail = $_POST['uemail'];
    $upass = $_POST['upass'];
    $role = $_POST['role'];

    $perm = $_POST['permissions'] ?? [];
    $permissions = implode(",", $perm);

    $check = mysqli_query($conn,"
        SELECT *
        FROM users
        WHERE uemail='$uemail'
        AND uid != '$uid'
    ");

    if(mysqli_num_rows($check) > 0)
    {
        echo "<h3 style='color:red;'>
                Email already exists!
              </h3>";
    }
    else
    {
        mysqli_query($conn,"
            UPDATE users
            SET
                uname='$uname',
                uemail='$uemail',
                upass='$upass',
                role='$role',
                permissions='$permissions'
            WHERE uid='$uid'
        ");

        header("Location: adduser.php?msg=updated");
        exit;
    }
}

/* =========================
   ADD USER
========================= */
if(isset($_POST['add']))
{
    $uname = $_POST['uname'];
    $uemail = $_POST['uemail'];
    $upass = $_POST['upass'];
    $role = $_POST['role'];

    $perm = $_POST['permissions'] ?? [];
    $permissions = implode(",", $perm);

    $check = mysqli_query($conn,"
        SELECT *
        FROM users
        WHERE uemail='$uemail'
    ");

    if(mysqli_num_rows($check) > 0)
    {
        echo "<h3 style='color:red;'>
                Email already exists!
              </h3>";
    }
    else
    {
        mysqli_query($conn,"
            INSERT INTO users
            (uname,uemail,role,upass,permissions)
            VALUES
            ('$uname','$uemail','$role','$upass','$permissions')
        ");

        echo "<h3 style='color:green;'>
                User Created Successfully ✔
              </h3>";
    }
}
?>

<div class="content">

<h2>
<?php echo $edit ? "Update User 👤" : "Add User 👤"; ?>
</h2>

<?php

if(isset($_GET['msg']))
{
    if($_GET['msg']=="deleted")
    {
        echo "<h3 style='color:red;'>
                User Deleted Successfully ✔
              </h3>";
    }

    if($_GET['msg']=="updated")
    {
        echo "<h3 style='color:green;'>
                User Updated Successfully ✔
              </h3>";
    }
}
?>

<form method="POST">

<input type="hidden"
       name="uid"
       value="<?php echo $uid; ?>">

<!-- USERNAME -->
Username:
<input type="text"
       name="uname"
       value="<?php echo $uname; ?>"
       required><br><br>

<!-- EMAIL -->
Email:
<input type="email"
       name="uemail"
       value="<?php echo $uemail; ?>"
       required><br><br>

<!-- PASSWORD -->
Password:
<input type="password"
       name="upass"
       value="<?php echo $upass; ?>"
       minlength="8"
       maxlength="8"
       pattern=".{8}"
       title="Password must be exactly 8 characters"
       required><br><br>

<!-- ROLE -->
Role:
<input type="text"
       name="role"
       value="<?php echo $role; ?>"
       required><br><br>

<!-- PERMISSIONS -->
Permissions:

<div style="
border:1px solid #ccc;
padding:15px;
width:300px;
background:#f9f9f9;
">

<label>
<input type="checkbox"
       name="permissions[]"
       value="rooms"
<?php if(in_array("rooms",$permissions)) echo "checked"; ?>>
Rooms
</label><br><br>

<label>
<input type="checkbox"
       name="permissions[]"
       value="booking"
<?php if(in_array("booking",$permissions)) echo "checked"; ?>>
Booking
</label><br><br>

<label>
<input type="checkbox"
       name="permissions[]"
       value="customer"
<?php if(in_array("customer",$permissions)) echo "checked"; ?>>
Customer
</label><br><br>

<label>
<input type="checkbox"
       name="permissions[]"
       value="services"
<?php if(in_array("services",$permissions)) echo "checked"; ?>>
Services
</label><br><br>

<label>
<input type="checkbox"
       name="permissions[]"
       value="packages"
<?php if(in_array("packages",$permissions)) echo "checked"; ?>>
Packages
</label><br><br>

<label>
<input type="checkbox"
       name="permissions[]"
       value="invoice"
<?php if(in_array("invoice",$permissions)) echo "checked"; ?>>
Invoice
</label><br><br>

<label>
<input type="checkbox"
       name="permissions[]"
       value="payments"
<?php if(in_array("payments",$permissions)) echo "checked"; ?>>
Payments
</label>

</div>

<br>

<?php if($edit){ ?>

<button name="update"
        style="padding:10px 20px;background:blue;color:white;border:none;">
    Update User
</button>

<a href="adduser.php">
    <button type="button"
            style="padding:10px 20px;background:gray;color:white;border:none;">
        Cancel
    </button>
</a>

<?php } else { ?>

<button name="add"
        style="padding:10px 20px;background:green;color:white;border:none;">
    Create User
</button>

<?php } ?>

<a href="Adashboard.php">
    <button type="button"
            style="padding:10px 20px;background:#555;color:white;border:none;">
        ⬅ Back
    </button>
</a>

</form>

<hr>

<h3>All Users</h3>

<table border="1" cellpadding="10" cellspacing="0">

<tr style="background:#ddd;">
    <th>ID</th>
    <th>Username</th>
    <th>Email</th>
    <th>Password</th>
    <th>Role</th>
    <th>Permissions</th>
    <th>Created At</th>
    <th>Actions</th>
</tr>

<?php

$res = mysqli_query($conn,"
    SELECT *
    FROM users
    ORDER BY uid DESC
");

while($row = mysqli_fetch_assoc($res))
{
?>

<tr>

<td><?php echo $row['uid']; ?></td>
<td><?php echo $row['uname']; ?></td>
<td><?php echo $row['uemail']; ?></td>
<td><?php echo $row['upass']; ?></td>
<td><?php echo $row['role']; ?></td>
<td><?php echo $row['permissions']; ?></td>
<td><?php echo $row['created_at']; ?></td>

<td>

<!-- UPDATE -->
<a href="adduser.php?edit=<?php echo $row['uid']; ?>"
   title="Update User"
   style="font-size:24px;text-decoration:none;">
   🔄
</a>

&nbsp;&nbsp;&nbsp;

<!-- DELETE -->
<a href="adduser.php?delete=<?php echo $row['uid']; ?>"
   onclick="return confirm('Delete this user?');"
   title="Delete User"
   style="font-size:24px;text-decoration:none;">
   🗑️
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>