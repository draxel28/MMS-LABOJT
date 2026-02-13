<?php
include('includes/config.php');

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
    <!-- Table -->
    <table id="example1" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Fullname</th>
                <th>Email</th>
                <th>Expiry</th>
                <th>Action</th>
            </tr>
        </thead>
    <tbody>
        <?php
        while ($row = $result->fetch_assoc()) {
            while ($row = $result->fetch_assoc()) {
                $expiryDate = strtotime($row['expiry_date']);
                $currentDate = time();
                $daysDifference = floor(($expiryDate - $currentDate) / (60 * 60 * 24));
            
                $membershipStatus = ($daysDifference < 0) ? 'Expired' : 'Active';
                $rowClass = ($membershipStatus === 'Expired') ? 'table-danger' : '';
            
                echo "<tr class='{$rowClass}'>";
                echo "<td>{$row['membership_number']}</td>";
                echo "<td>{$row['fullname']}</td>";
                echo "<td>{$row['email']}</td>";
                if ($row['expiry_date'] === NULL) {
                    echo "<td>NONE</td>";
                } else {
                    $expiryDate = new DateTime($row['expiry_date']);
                    $currentDate = new DateTime();
            
                    $daysRemaining = $currentDate->diff($expiryDate)->days;
            
                    echo "<td>{$row['expiry_date']}<br><small>{$daysRemaining} days remaining</small></td>";
                }
            
                // Check if membership is expired and send email
              
            
                // Button to trigger modal and populate form
                echo "<td>";
                echo "<button type='button' class='btn btn-primary' onclick='populateModal(\"{$row['email']}\", \"{$row['fullname']}\")' data-toggle='modal' data-target='#exampleModal'>Notify</button>";
                echo "</td>";
                echo "</tr>";
            }}
        ?>
    </tbody>
</table>
</div>

   

<!-- Button trigger modal -->


<!-- Modal -->


<form id="notificationForm" method="POST" action="">
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="notificationModalLabel">Send Notification</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                <div class="form-group">
                    <label for="exampleInputEmail1">Full Name: </label>
                    <input type="text" class="form-control" id="modalFullname" aria-describedby="emailHelp" placeholder="Enter Name" name="fullname">
                    
                </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">Email address</label>
                        <input type="email" class="form-control" id="modalEmail" aria-describedby="emailHelp" placeholder="Enter email" name="email">
                        <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
                    </div>
                    <div class="form-group">
                        <label for="notificationMessage">Message:</label>
                        <textarea class="form-control" id="notificationMessage" name="message" rows="5"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="sendNotificationButton" name="notify">Send Notification</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    // Function to populate modal with data
    function populateModal(email, fullname) {
        document.getElementById('modalEmail').value = email;
        document.getElementById('modalFullname').value = fullname;
        // You can similarly populate other fields if needed
    }
</script>









<!----PHP MAILER ADDED DREX----->

<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'phpMailer/src/Exception.php';
require 'phpMailer/src/PHPMailer.php';
require 'phpMailer/src/SMTP.php';


// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["notify"])) {
    // Get the email, fullname, and message from the form
    $email = $_POST["email"];
    $fullname = $_POST["fullname"];
    $message = $_POST["message"];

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
        $mail->Subject = 'Notification from YourWebsite';
        // Include the message content in the email body
        $mail->Body = 'Hello '.$fullname .'<br>'. $message . '<br><br>Regards,<br>Membership Management System';

        // Send email
        if ($mail->send()) {
            echo "Email sent successfully.";
        } else {
            echo "Email could not be sent. Mailer Error: " . $mail->ErrorInfo;
        }
    } catch (Exception $e) {
        // Handle exceptions
        echo "An error occurred: " . $e->getMessage();
    }
}

?>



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
    <!-- Add your JavaScript libraries here -->
    

</body>
</html>
