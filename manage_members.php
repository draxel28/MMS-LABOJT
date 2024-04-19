<?php
include('includes/config.php');

$selectQuery = "SELECT * FROM members ORDER BY created_at DESC";
$result = $conn->query($selectQuery);


if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $membershipType = $_POST['membershipType'];
    $membershipAmount = $_POST['membershipAmount'];

    $insertQuery = "INSERT INTO membership_types (type, amount) VALUES ('$membershipType', $membershipAmount)";
    
    if ($conn->query($insertQuery) === TRUE) {
        $successMessage = 'Membership type added successfully!';
        // header("Location: dashboard.php");
        // exit();
    } else {
        echo "Error: " . $insertQuery . "<br>" . $conn->error;
    }
}


?>

<?php include('includes/header.php');?>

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
                                                <th>Address</th>
                                                <th>Course</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $counter = 1;
                                            while ($row = $result->fetch_assoc()) {

                                                $expiryDate = strtotime($row['expiry_date']);
                                                $currentDate = time();
                                                $daysDifference = floor(($expiryDate - $currentDate) / (60 * 60 * 24));

                                                $membershipStatus = ($daysDifference < 0) ? 'Expired' : 'Active';
                                                $rowClass = ($membershipStatus === 'Expired') ? 'table-danger' : ''; // Remove table-success class

                                                // Filter by status if selected
                                                if(isset($_GET['status'])) {
                                                    $filterStatus = $_GET['status'];
                                                    if($filterStatus === 'active' && $membershipStatus !== 'Active') {
                                                        continue; // Skip if filtering by active and status is not active
                                                    }
                                                    if($filterStatus === 'expired' && $membershipStatus !== 'Expired') {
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
                                                echo "<td>{$row['address']}</td>";
                                                echo "<td>{$membershipTypeName}</td>";
                                                echo "<td>";

                                                // Conditionally style the membership status
                                                if ($membershipStatus === 'Active') {
                                                    echo "<span class='text-success'>{$membershipStatus}</span>";
                                                } else {
                                                    echo $membershipStatus;
                                                }

                                                echo "</td>";

                                                echo "<td>";

                                                if (!empty($row['expiry_date'])) {
                                                    echo "<a href='memberProfile.php?id={$row['id']}' class='btn btn-info'><i class='fas fa-id-card'></i></a>";
                                                }

                                                echo "
                                                    <a href='edit_member.php?id={$row['id']}' class='btn btn-primary'><i class='fas fa-edit'></i></a>
                                                    <button class='btn btn-danger' onclick='deleteMember({$row['id']})'><i class='fas fa-trash'></i></button>
                                                </td>";
                                                echo "</tr>";

                                                $counter++;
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

        function deleteMember(id) {
            if (confirm("Are you sure you want to delete this member?")) {
                window.location.href = 'delete_members.php?id=' + id;
            }
        }
    </script>
</body>
</html>