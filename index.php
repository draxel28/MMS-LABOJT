<?php

include('includes/config.php');

// Login Logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['login'])) {
        $name = $_POST['name']; // Change variable name from $email to $username
        $password = $_POST['password'];

        // Check if username and password are empty
        if (empty($name) || empty($password)) {
            $error_message = "Username and password are required!"; // Update error message
        } else {
            $hashed_password = md5($password);

            // Modify the SQL query to select based on the 'username' column
            $sql = "SELECT * FROM users WHERE email = '$name' AND password = '$hashed_password'";
            $result = $conn->query($sql);


            
            if ($result->num_rows == 1) {
                $row = $result->fetch_assoc();

                $_SESSION['user_id'] = $row['id'];
                $_SESSION['name'] = $row['name']; // Update session variable to store username
                $_SESSION['role'] = $row['user_type']; // Use 'user_type' instead of 'role'

                if ($_SESSION['role'] == 'admin') {
                    header("Location: dashboard.php");
                    exit();
                } else {
                    header("Location: user_welcome.php");
                    exit();
                }

            } else {
                $error_message = "Invalid username or password!"; // Update error message
            }
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Membership Management System</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
    <link rel="icon" href="./dist/img/ATS-PUPMB-LOGO.png" type="image/gif" />
</head>

<style>
    body, html {
        height: 100%;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        background-image: none; /* Remove the background image */
    }

    .login-logo a {
        color: black;
        font-family: Georgia, 'Times New Roman', Times, serif;
        font-weight: 500;
    }

    .login-box {
            width: 100%;
            max-width: 400px; /* Adjust as needed */
            text-align: center;
        }

      .btn:hover {
    opacity: 0.8;
  }

    .show-password-icon {
        cursor: pointer;
    }
</style>

<body>
<div class="login-box">
    <div class="login-logo">
        <a href="#"><b>Membership Management</b> System</a>
    </div>
    <!-- /.login-logo -->
    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Log in Here!</p>

            <!-- Error Message -->
            <?php if(isset($error_message)) { ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $error_message; ?>
                </div>
            <?php } ?>


            <!-- Login Form -->
            <form action="" method="POST">
                <div class="input-group mb-3">
                    <input type="text" class="form-control" name="name" placeholder="Username">

                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span> <!-- Change icon to user icon -->
                        </div>
                    </div>
                </div>
                <div class="input-group mb-3">
                    <input type="password" class="form-control" name="password" id="password" placeholder="Password">
                    <div class="input-group-append">
                    </div>
                    <div class="input-group-append">
                        <div class="input-group-text show-password-icon" onclick="togglePasswordVisibility()">
                            <span class="fas fa-eye"></span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <button style="background-color: rgb(185, 0, 46); border: none; transition: 0.2s; " type="submit" name="login" class="btn btn-success btn-block">Log In</button>
                    </div>
                    <!-- /.col -->
                </div>
            </form>
            <!-- /.login-card-body -->

            <!-- Sign Up Form -->
            <p class="mt-3">New User? <a href="signup.php">Sign Up Here!</a></p>
        </div>
    </div>
</div>

<!-- /.login-box -->

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>

<script>
    function togglePasswordVisibility() {
        var passwordInput = document.getElementById("password");
        var passwordIcon = document.querySelector(".show-password-icon");

        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            passwordIcon.innerHTML = '<span class="fas fa-eye-slash"></span>';
        } else {
            passwordInput.type = "password";
            passwordIcon.innerHTML = '<span class="fas fa-eye"></span>';
        }
    }
</script>

</body>
</html>
