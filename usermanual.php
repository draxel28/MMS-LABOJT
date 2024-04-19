<?php
include('includes/config.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

?>

<?php include('includes/header.php');?>

<style>
    .header-card{
      padding: 13px 13px 10px 20px;
      border-bottom: 2px solid;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: rgb(185, 0, 46);
    }

    .header-card h3{
      font-weight: 600px;
      font-size: 16px;
      color: white;
    }

    .header-card h3 i{
      color: white;
    }

    .pass_email{
        display: flex;
    }
    .pass_email form{
        width: 50%;
    }

</style>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
<div class="wrapper">
    <?php include('includes/nav.php');?>
    <?php include('includes/sidebar.php');?>

    <div class="content-wrapper">
        <?php include('includes/pagetitle.php');?>

        <section class="content">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="header-card">
                                <h3><i style="margin-right: 5px; margin-left: 3px; " class="fa-solid fa-book"></i> Help and Support</h3>
                            </div>
                            <form method="post" action="">
                                <h1>HELP AND SUPPORT CONTENT HERE</h1>
                            </form>
                        </div>
                            
                    </div>
                </div>
            </div>
        </section>
    </div>

    <aside class="control-sidebar control-sidebar-dark">
    </aside>

    <footer class="main-footer">
    <strong> &copy; <?php echo date('Y');?> LabOJT@gmail.com</a> -</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Developed By</b> <a href="#">LabOJT</a>
    </div>
  </footer>
</div>



<?php include('includes/footer.php');?>






</body>
<!-- Visit codeastro.com for more projects -->
</html>
