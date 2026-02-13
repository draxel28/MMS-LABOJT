<?php
include('includes/config.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_name = $_SESSION['username'];

// Fetch and display user-specific data based on the logged-in user's role

?>

<!-- Your HTML and PHP code for user dashboard goes here -->


<?php
function getSystemNameagain()
{
    global $conn;

    $systemNameQuery = "SELECT system_name FROM settings";
    $systemNameResult = $conn->query($systemNameQuery);

    if ($systemNameResult->num_rows > 0) {
        $systemNameRow = $systemNameResult->fetch_assoc();
        return $systemNameRow['system_name'];
    } else {
        return '';
    }
}

function getLogoagainUrl()
{
    global $conn;

    $logoQuery = "SELECT logo FROM settings";
    $logoResult = $conn->query($logoQuery);

    if ($logoResult->num_rows > 0) {
        $logoRow = $logoResult->fetch_assoc();
        return $logoRow['logo'];
    } else {
        return '';
    }
}
?>

<?php include('includes/header.php'); ?>



<style>
    .container{
        background-color: transparent;
        padding: 20px;
        text-align: center;
    }

    .id_container{
        height: 55vh;
        background: rgba(238,238,238,0.6);
        -webkit-backdrop-filter: blur(11px);
        backdrop-filter: blur(11px);
        border: 1px solid rgba(238,238,238,0.3);
        border-radius: 15px;
        padding: 10px 110px;
        -webkit-box-shadow: 0 1px 8px 0.5px #535353;
        -moz-box-shadow: 0 1px 8px 0.5px #535353;
        box-shadow: 0 1px 8px 0.5px #535353;
        
    }

    .id_container h1{
        font-size: 60px;
        margin-top: 5%;
        font-family: Arial, Helvetica, sans-serif;
        font-weight: 700;
    }

    .up-container{
        background-color: transparent;
    }

    .brand-image{
        width: 100px;
        margin-top: 20px;
    }



.register a{
    text-decoration: none;
    color: white;
    list-style-type: none;
    font-size: 18px;
    display: inline-block;
    outline: 0;
    border: 0;
    cursor: pointer;
    will-change: box-shadow,transform;
    background: radial-gradient( 100% 100% at 100% 0%, #FFA0B4 0%, #DF0433 100% );
    box-shadow: 0px 0.01em 0.01em rgb(45 35 66 / 40%), 0px 0.3em 0.7em -0.01em rgb(45 35 66 / 30%), inset 0px -0.01em 0px rgb(58 65 111 / 50%);
    border-radius: 30px;
    color: #fff;
    text-shadow: 0 1px 0 rgb(0 0 0 / 40%);
    transition: box-shadow 0.15s ease, transform 0.15s ease;
    padding: 15px 36px;
    margin-top: 30px;
}

.register a:hover {
  box-shadow: 0px 0.1em 0.2em rgb(45 35 66 / 40%), 0px 0.4em 0.7em -0.1em rgb(45 35 66 / 30%), inset 0px -0.1em 0px #303030;
  transform: translateY(-0.1em);
}

.register a:active {
  box-shadow: inset 0px 0.1em 0.6em #3c4fe0;
  transform: translateY(0em);
}
</style>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
    <div class="wrapper">
        <?php include('includes/nav.php');?>
        <?php include('includes/user_sidebar.php');?>

        
        <div class="content-wrapper">

            <section class="content">

            
                <div class="container-fluid">


                <div class="up-container">
                    <!-- Brand Logo -->
                <center><img src="<?php echo getLogoagainUrl(); ?>" alt="Logo" class="brand-image"></center>
                </div>

                    <!-- Content here -->
                    <div class="container">
                        <div class="id_container" id="membership-report">
                                    <!-- Login Page Content Here -->
                            <h1>Welcome, <?php echo $user_name; ?>!</h1>
                        <hr>
                            <div class="text_container">
                                <h2>Register to have full access to <strong><span>Membership Management System</span></strong></h2>
                            </div>
                            <div class="register">
                                <a href="user_register.php" class="btn btn-primary" >Register</a>
                            </div>

                        </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <footer class="main-footer">
            <strong> &copy; <?php echo date('Y');?> LabOJT@gmail.com</a> -</strong>
            All rights reserved.
            <div class="float-right d-none d-sm-inline-block">
                <b>Developed By</b> <a href="#">LabOJT</a>
            </div>
        </footer>
    </div>
    <!-- ./wrapper -->
    <?php include('includes/footer.php');?>


</body>
</html>