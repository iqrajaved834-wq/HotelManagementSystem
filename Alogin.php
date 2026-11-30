<?php
session_start();
include("db.php");

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    if(strlen($password) != 8){
        $error = "Password must be exactly 8 characters";
    } else {

        // ADMIN LOGIN
        $admin_query = "SELECT * FROM alogin WHERE aemail='$email' AND apassword='$password'";
        $admin_run = mysqli_query($conn, $admin_query);

        if(mysqli_num_rows($admin_run) == 1){
            $admin = mysqli_fetch_assoc($admin_run);
            $_SESSION['admin'] = $admin['aemail'];
            $_SESSION['role'] = "Admin";
            echo "<script>alert('Admin Login Successful'); window.location.href='Adashboard.php';</script>";

        } else {

            // USER LOGIN
            $user_query = "SELECT * FROM users WHERE uemail='$email' AND upass='$password'";
            $user_run = mysqli_query($conn, $user_query);

            if(mysqli_num_rows($user_run) == 1){
                $user = mysqli_fetch_assoc($user_run);
                $_SESSION['uid'] = $user['uid'];
                $_SESSION['uname'] = $user['uname'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['permissions'] = $user['permissions'];
                echo "<script>alert('User Login Successful'); window.location.href='userpanel.php';</script>";

            } else {
                $error = "Invalid Email or Password";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - Snow Breeze Hotel</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Hero Background */
        .hero {
            background-image: url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb');
            background-size: cover;
            background-position: center;
            height: 100vh;
            position: relative;
            color: white;
        }

        .overlay {
            background: rgba(0,0,0,0.6);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            top: 50%;
            transform: translateY(-50%);
        }

        .login-box {
            background: rgba(255,255,255,0.95);
            padding: 40px;
            border-radius: 15px;
            width: 380px;
            margin: 0 auto;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .login-box h2 {
            color: #2c3e50;
            margin-bottom: 25px;
        }

        .login-box input {
            border-radius: 8px;
        }

        .login-box button {
            background: #2c3e50;
            border: none;
            border-radius: 8px;
            padding: 10px;
            font-size: 16px;
        }

        .login-box button:hover {
            background: #34495e;
        }
    </style>

</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Snow Breeze Hotel 🏨</span>
    </div>
</nav>

<!-- HERO SECTION -->
<div class="hero text-center">
    <div class="overlay"></div>

    <div class="container hero-content">

        <h1 class="display-4 mb-2">Snow Breeze Hotel</h1>
        <p class="lead mb-4">Murree, Pakistan — Admin Portal</p>

        <!-- LOGIN BOX -->
        <div class="login-box">

            <h2>🔐 Login</h2>

            <?php if(isset($error)){ ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php } ?>

            <form method="POST">

                <div class="mb-3">
                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="Enter Email"
                           required>
                </div>

                <div class="mb-3">
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Enter 8 character password"
                           minlength="8"
                           maxlength="8"
                           required>
                </div>

                <div class="d-grid">
                    <button type="submit" name="login" class="btn btn-dark btn-lg">
                        Login
                    </button>
                </div>

            </form>

        </div>
        <!-- END LOGIN BOX -->

    </div>
</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center p-3">
    Snow Breeze Hotel Management System © 2026
</footer>

</body>
</html>