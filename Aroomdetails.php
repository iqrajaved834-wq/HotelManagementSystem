<?php
session_start();
include("db.php");

// ✅ 'user_id' ki jagah 'uid' check karo
if(isset($_SESSION['admin'])){
    include("admin_sidebar.php");
}
elseif(isset($_SESSION['uid'])){
    $perms = explode(",", $_SESSION['permissions']);
    if(!in_array('rooms', $perms)){
        echo "<h3 style='color:red;'>Access Denied!</h3>";
        exit;
    }
    include("user_sidebar.php");
}
else{
    header("Location: Alogin.php");
    exit;
}
?>


<div class="content">

<h2>Room Management 🛏️</h2>

<div style="margin-top:40px;">

    <a href="Aviewroom.php">
        <button style="padding:15px 30px; margin:10px; background:#3498db; color:white; border:none;">
            View Rooms
        </button>
    </a>

    <a href="Aaddroom.php">
        <button style="padding:15px 30px; margin:10px; background:#2ecc71; color:white; border:none;">
            Add Room
        </button>
    </a>

</div>

</div>