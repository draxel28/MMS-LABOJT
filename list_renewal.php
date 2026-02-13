<?php
include('includes/config.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'phpMailer/src/Exception.php';
require 'phpMailer/src/PHPMailer.php';
require 'phpMailer/src/SMTP.php';





$selectQuery = "SELECT * FROM members";
$result = $conn->query($selectQuery);

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}


?>

<?php include('includes/header.php');?>

<style>
        .table-danger {
            background-color: #f8d7da; /* Light red background */
            color: #721c24; /* Dark red text */
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
    <div class="wrapper">
        <?php include('includes/nav.php');?>
        <?php include('includes/sidebar.php');?>
        <div class="content-wrapper">
            <?php include('includes/pagetitle.php');?>
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Members DataTable</h3>
                                </div>
                                <div class="card-body">
                                    <!-- Filter Form -->
                                    <form action="" method="get">
                                        <div class="form-group">
                                            <label for="status">Filter by Status:</label>
                                            <select name="status" id="status" class="form-control">
                                                <option value="">All</option>
                                                <option value="active">Active</option>
                                                <option value="expired">Expired</option>
                                            </select>
                                        </div>
                                        <button style="margin-bottom: 15px;" type="submit" class="btn btn-primary">Filter</button>
                                    </form>

                                    <!-- Table -->
                                    <table id="example1" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Fullname</th>
                                                <th>Contact</th>
                                                <th>Email</th>
                                                <th>Course</th>
                                                <th>Expiry</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                            $counter = 1;
                                            $counter = 1;
while ($row = $result->fetch_assoc()) {
    $expiryDate = strtotime($row['expiry_date']);
    $currentDate = time();
    $daysDifference = floor(($expiryDate - $currentDate) / (60 * 60 * 24));

    $membershipStatus = ($daysDifference < 0) ? 'Expired' : 'Active';
    $rowClass = ($membershipStatus === 'Expired') ? 'table-danger' : ''; // Add or remove 'table-danger' class based on membership status

    // Filter by status if selected
    if (isset($_GET['status'])) {
        $filterStatus = $_GET['status'];
        if ($filterStatus === 'active' && $membershipStatus !== 'Active') {
            continue; // Skip if filtering by active and status is not active
        }
        if ($filterStatus === 'expired' && $membershipStatus !== 'Expired') {
            continue; // Skip if filtering by expired and status is not expired
        }
    }

    $membershipTypeId = $row['membership_type'];
    $membershipTypeQuery = "SELECT type FROM membership_types WHERE id = $membershipTypeId";
    $membershipTypeResult = $conn->query($membershipTypeQuery);
    $membershipTypeRow = $membershipTypeResult->fetch_assoc();
    $membershipTypeName = ($membershipTypeRow) ? $membershipTypeRow['type'] : 'Unknown';

    echo "<tr class='{$rowClass}'>";
    echo "<td>{$row['membership_number']}</td>";
    echo "<td>{$row['fullname']}</td>";
    echo "<td>{$row['contact_number']}</td>";
    echo "<td>{$row['email']}</td>";
    echo "<td>{$membershipTypeName}</td>";
    if ($row['expiry_date'] === NULL) {
        echo "<td>NONE</td>";
    } else {
        $expiryDate = new DateTime($row['expiry_date']);
        $currentDate = new DateTime();

        $daysRemaining = $currentDate->diff($expiryDate)->days;

        echo "<td>{$row['expiry_date']}<br><small>{$daysRemaining} days remaining</small></td>";
    }

    // Conditional styling for the status
    if ($membershipStatus === 'Active') {
        echo "<td style='color: green;'>{$membershipStatus}</td>";
    } else {
        echo "<td>{$membershipStatus}</td>";
    }

    // Send email if membership is expired
    if ($membershipStatus === 'Expired') {
        sendEmail($row['email'], $row['fullname']);
    }

    echo "<td>
            <a href='renew.php?id={$row['id']}' class='btn btn-success'>Renew</a>
          </td>";
    echo "</tr>";

    $counter++;
}

function sendEmail($email, $fullname) {
    // shoud lbrayr

    try {
        // Instantiate PHPMailer
        $mail = new PHPMailer(true);

        // SMTP configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'labojtmms@gmail.com';
        $mail->Password = 'xkjj vytl keeo mwvc';
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        // Sender
        $mail->setFrom('labojtmms@gmail.com');

        // Recipient
        $mail->addAddress($email);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Notification: Your Membership is Expired';
        $mail->Body = 'Hello '.$fullname .',<br><br>Your membership has expired. Please renew your membership to continue enjoying our services.<br><br>Regards,<br>Membership Management System by LabOJT';

        // Send email
        $mail->send();
    } catch (Exception $e) {
        // Handle exceptions
        echo "An error occurred: " . $e->getMessage();
    }
}
?>
                                        
                                        </tbody>
                                    </table>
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
        
<?php


?>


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
</body>
</html>









