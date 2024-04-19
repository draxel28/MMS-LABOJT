<?php
include('includes/config.php');

// Initialize variables
$name = $email = $password = $confirm_password = '';
$error_message = $success_message = '';

// Form submission handling
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate form inputs
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Perform further validation
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error_message = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email format!";
    } elseif ($password !== $confirm_password) {
        $error_message = "Password and Confirm Password do not match!";
    } else {
        // Hash the password before storing it in the database
        $hashed_password = md5($password);

        // Insert user data into the database
        $insert_stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        if ($insert_stmt->execute([$name, $email, $hashed_password])) {
            // Store user name in session
            $_SESSION['user_name'] = $name;
            $success_message = "Registration successful!";
            // Optionally, you can redirect the user to another page after successful registration
            header("Location: index.php");
            exit();
        } else {
            $error_message = "Registration failed. Please try again later.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>ATS Membership Management SYSTEM</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
  <link rel="icon" href="./dist/img/ATS-PUPMB-LOGO.png" type="image/gif" />
</head>


<style>
  body{
    justify-content: center;
    align-items: center;
    background-image: url("./dist/img/ATS-BG.jpg");
    background-size: cover;
    background-repeat: no-repeat;
    height: 9vh;
    display: flexbox;
  }

  .form{
    background-color: blueviolet;
    width: 25%;
  }

  .form_container{
    width: 100%;
    justify-content: center;
    align-items: center;
    margin: auto;
    display: flex;
  }

  .form_sec_main{
    padding: 20px;
  }

  .input-container {
    width: 100%;
    margin-bottom: 10px;
  }

  .input-container label {
    display: block;
    margin-bottom: 5px;
  }

  .input-container input[type="text"],
  .input-container input[type="email"],
  .input-container input[type="password"] {
    width: 100%;
    padding: 10px;
    box-sizing: border-box;
  }

  .login-logo a {
    color: white;
    font-family: Georgia, 'Times New Roman', Times, serif;
    font-weight: 500;
  }

  .org-logo-name{
    color: white;
    font-family: Georgia, 'Times New Roman', Times, serif;
    font-weight: 500;
    margin-right: 160px;
    text-align: center;
  }

  .org-logo-name h1{
    font-size: 50px;
    letter-spacing: 1px;
    font-weight: 800;
  }

  .org-logo-name .logo img{
    width: 200px;
    height: 200px;
  }

.login-box{
  margin-top: 15%;
  margin-left: 20%;
}


.reg{
  text-align: center;
  width: 100%;
  margin-top: 10px;
}

.reg p{
  margin-bottom: -7px;
}

.form_header{
    text-align: center;
    width: 100%;
    background-color: aquamarine;
}

.title{
    text-align: center;
}

</style>


<body>

    <div class="title">
        <h1>Membership</h1>
        <h1>Management System</h1>
    </div>
    
    <?php
    if (!empty($error_message)) {
        echo '<div style="color: red;">' . $error_message . '</div>';
    } elseif (!empty($success_message)) {
        echo '<div style="color: green;">' . $success_message . '</div>';
    }
    ?>
    <div class="form_container">


        <form class="form" method="POST" action="">

        <div class="form_header">
            <h2>Registration Form</h2>
        </div>
            
            <div class="form_sec_main">
                <div class="input-container">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" value="<?php echo $name; ?>" placeholder="Name">
                </div>

                <div class="input-container">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo $email; ?>" placeholder="Email">
                </div>

                <div class="input-container">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" placeholder="Password">
                </div>

                <div class="input-container">
                    <label for="confirm_password">Confirm Password:</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password">
                </div>

                <button type="submit">Register</button>

                <div class="reg">
                    <p>Already have an account?</p>
                    <a href="index.php">Login now</a>
                </div>
            </div>
            
        </form>
    </div>


    
</body>
</html>
