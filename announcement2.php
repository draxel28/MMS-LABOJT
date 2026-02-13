<?php
include('includes/config.php');

// Initialize $response
$response = array();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $announcement = $_POST['announcement'];

    $insertQuery = "INSERT INTO announcement (announcement, created_at) 
                    VALUES ('$announcement', NOW())";

    if ($conn->query($insertQuery) === TRUE) {
        $response['success'] = true;
        $response['message'] = 'Announcement successfully posted: ';
    } else {
        $response['message'] = 'Error: ' . $conn->error;
    }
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
</style>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
    <div class="wrapper">
        <?php include('includes/nav.php');?>
        <?php include('includes/sidebar.php');?>
        <div class="content-wrapper">
            <?php include('includes/pagetitle.php');?>
            <section class="content">
                <div class="container-fluid">
                <!-- Info boxes -->
                <div class="row">
                    <!-- left column -->
                    <div class="col-md-12">

<?php if (isset($response['success']) && $response['success']): ?>
    <div id="success-alert" class="alert alert-success alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <h5><i class="icon fas fa-check"></i> Success</h5>
        <?php echo $response['message']; ?>
    </div>
<?php elseif (!empty($response['message'])): ?>
    <div id="error-alert" class="alert alert-danger alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <h5><i class="icon fas fa-ban"></i> Error</h5>
        <?php echo $response['message']; ?>
    </div>
<?php endif; ?>


                        <!-- general form elements -->
                        <div class="card card-primary">
                            <div class="header-card">
                                <h3><i class="fas fa-keyboard"></i> Post your announcement here!</h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <form method="post" action="" enctype="multipart/form-data">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <label for="announcement">Announcement</label>
                                            <input type="text" class="form-control" id="announcement" name="announcement"
                                                   placeholder="Enter full name" required>
                                        </div>
                                    </div>
                                </div>

                                </div>
                                <!-- /.card-body -->

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Post</button>
                                </div>
                            </form>
                        </div>
                        <!-- /.card -->

                    </div>
                    <!--/.col (left) -->

                </div>
                <!-- /.row -->

            </div><!--/. container-fluid -->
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
    <!-- Add your JavaScript libraries here -->
    <script>
        $(function () {
            $("#example1").DataTable({
                "responsive": true,
                "autoWidth": false,
            });
            $('#example2').DataTable({
                "paging": true,
                "lengthChange": false,
                "searching": false,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
            });
        });

    </script>

<script>
    setTimeout(function(){
        document.getElementById('success-alert').style.display = 'none';
        document.getElementById('error-alert').style.display = 'none';
    }, 2000);
</script>


</body>
</html>
