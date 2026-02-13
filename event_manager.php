<?php
include('includes/config.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$response = array('success' => false, 'message' => '');

$membershipTypesQuery = "SELECT id, type, amount FROM membership_types";
$membershipTypesResult = $conn->query($membershipTypesQuery);

function generateUniqueFileName($originalName) {
    $timestamp = time();
    $extension = pathinfo($originalName, PATHINFO_EXTENSION);
    $uniqueName = $timestamp . '_' . uniqid() . '.' . $extension;
    return $uniqueName;
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $eventname = $_POST['eventname'];
    $eventdate = $_POST['eventdate'];
    $attendees = $_POST['attendees'];
    $location = $_POST['location'];
    $infos = $_POST['infos'];
    $evecode = $_POST['evecode'];
    $exttime = $_POST['exttime'];
   

    $insertQuery = "INSERT INTO event (eventname, eventdate, attendees, location, infos, evecode, exttime) 
                    VALUES ('$eventname', '$eventdate', '$attendees', '$location', '$infos', '$evecode', '$exttime')";

    if ($conn->query($insertQuery) === TRUE) {
        $response['success'] = true;
        $response['message'] = 'Event added successfully!';
    } else {
        $response['message'] = 'Error: ' . $conn->error;
    }
}
// Visit codeastro.com for more projects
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
    <?php include('includes/nav.php'); ?>

    <?php include('includes/sidebar.php'); ?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <?php include('includes/pagetitle.php'); ?>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <!-- Info boxes -->
                <div class="row">
                    <!-- left column -->
                    <div class="col-md-12">

                        <?php if ($response['success']): ?>
                            <div class="alert alert-success alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                <h5><i class="icon fas fa-check"></i> Success</h5>
                                <?php echo $response['message']; ?>
                            </div>
                        <?php elseif (!empty($response['message'])): ?>
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                <h5><i class="icon fas fa-ban"></i> Error</h5>
                                <?php echo $response['message']; ?>
                            </div>
                        <?php endif; ?>
                        <!-- Visit codeastro.com for more projects -->
                        <!-- general form elements -->
                        <div class="card card-primary">
                            <div class="header-card">
                                <h3><i class="fas fa-keyboard"></i> Add your Event Information</h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <form method="post" action="" enctype="multipart/form-data">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <label for="fullname">Title of Event</label>
                                            <input type="text" class="form-control" id="eventname" name="eventname"
                                                   placeholder="Enter Name of Event" required>
                                        </div>
                                        <div class="col-sm-3">
                                            <label for="dob">Date:</label>
                                            <input type="date" class="form-control" id="eventdate" name="eventdate" required>
                                        </div>
                                        <div class="col-sm-3">
                                            <label for="gender">Attendees:</label>
                                            <select class="form-control" id="gender" name="attendees" required>
                                                <option value="DEET">DEET</option>
                                                <option value="DIT">DIT</option>
                                                <option value="DOMT">DOMT</option>
                                            </select>
                                        </div>
                                    </div>


                                   
                                       
                                    <div class="row mt-3">
                                        <div class="col-sm-6">
                                            <label for="address">Location</label>
                                            <input type="text" class="form-control" id="location" name="location"
                                                   placeholder="Enter Location of Event" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="country">Message</label>
                                            <input type="text" class="form-control" id="message" name="message"
                                                   placeholder="Enter other information about event" required>
                                        </div>
                                    </div>
                                    <!-- Visit codeastro.com for more projects -->

                                    <div class="row mt-3">
                                        <div class="col-sm-6">
                                            <label for="postcode">Event Code</label>
                                            <input type="text" class="form-control" id="evecode" name="evecode"
                                                   placeholder="Enter event code" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="postcode">Exact Time</label>
                                            <input type="number" class="form-control" id="exttime" name="exttime"
                                                   placeholder="Enter Exact Time of Event" required>
                                        </div>
                                      
                                      
                        </div>

                                </div>
                                <!-- /.card-body -->

                                <div class="card-footer">
                                <button type="submitevent" class="btn btn-primary">Submit</button>
                                </div>
                            </form>
                        </div>
                        <!-- /.card -->

                    </div>
                    <!--/.col (left) -->

                </div>
                <!-- /.row -->
                <!-- Visit codeastro.com for more projects -->

            </div><!--/. container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
    <!-- Visit codeastro.com for more projects -->
    <!-- Main Footer -->
    <footer class="main-footer">
        <strong> &copy; <?php echo date('Y');?> LabOJT@gmail.com</a> -</strong>
        All rights reserved.
        <div class="float-right d-none d-sm-inline-block">
        <b>Developed By</b> <a href="#">LabOJT</a>
        </div>
    </footer>
</div>
<!-- ./wrapper -->

<?php include('includes/footer.php'); ?>
</body>
</html>
