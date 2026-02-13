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

<!-- Add modal dialog for sending email notifications -->
<div class="modal fade" id="notificationModal" tabindex="-1" aria-labelledby="notificationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="notificationModalLabel">Send Email Notification</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Compose your email message here:</p>
                <textarea id="notificationMessage" class="form-control" rows="4"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="sendNotificationButton">Send Notification</button>
            </div>
        </div>
    </div>
</div>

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
                                                <th>Action</th> <!-- New column for the notification button -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            while ($row = $result->fetch_assoc()) {
                                                $expiryDate = strtotime($row['expiry_date']);
                                                $currentDate = time();
                                                $daysDifference = floor(($expiryDate - $currentDate) / (60 * 60 * 24));

                                                $membershipStatus = ($daysDifference < 0) ? 'Expired' : 'Active';
                                                $rowClass = ($membershipStatus === 'Expired') ? 'table-danger' : ''; // Add or remove 'table-danger' class based on membership status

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

                                                // Notification button
                                                echo "<td><button class='btn btn-primary notify-button' data-email='{$row['email']}' data-fullname='{$row['fullname']}'>Notify</button></td>";

                                                echo "</tr>";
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

            // Handle click event on notification button
            $('.notify-button').click(function () {
                var email = $(this).data('email');
                var fullname = $(this).data('fullname');

                // Set email and fullname in the modal
                $('#notificationModal').data('email', email);
                $('#notificationModal').data('fullname', fullname);

                // Show the modal
                $('#notificationModal').modal('show');
            });

            // Handle click event on send notification button in modal
            $('#sendNotificationButton').click(function () {
                var email = $('#notificationModal').data('email');
                var fullname = $('#notificationModal').data('fullname');
                var message = $('#notificationMessage').val();

                // You can implement your email sending logic here
                // Example: AJAX request to a PHP script for sending email
                // $.post('send_email.php', { email: email, fullname: fullname, message: message }, function(response) {
                //     alert(response); // Display response from the server
                // });

                // For demonstration purposes, let's just display an alert
                alert('Sending email to ' + fullname + ' (' + email + ') with message: ' + message);

                // Close the modal
                $('#notificationModal').modal('hide');
            });
        });
    </script>
</body>
</html>
