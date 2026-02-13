<?php
include('includes/config.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$response = array('success' => false, 'message' => '');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Initialize response array
    $response = array();

    // Handle file upload if a file is selected
    if (!empty($_FILES["blogpict"]["name"])) {
        $targetDir = "uploads/"; // Specify the directory where files will be uploaded
        $blogpict = basename($_FILES["blogpict"]["name"]);
        $targetFilePath = $targetDir . $blogpict;
        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

        // Allow certain file formats
        $allowTypes = array('jpg', 'jpeg', 'png', 'pdf');
        if (in_array($fileType, $allowTypes)) {
            // Upload file to server
            if (move_uploaded_file($_FILES["blogpict"]["tmp_name"], $targetFilePath)) {
                // Insert form data into database
                $blogname = $_POST['blogname'];
                $blogcategory = $_POST['blogcategory'];
                $blogcontent = $_POST['blogcontent'];
                $authorname = $_POST['authorname'];
           
                $insertQuery = "INSERT INTO blog (title, category, content, author, blogpict) 
                VALUES ('$blogname', '$blogcategory', '$blogcontent' ,'$authorname', '$blogpict')";

                // Execute the query
                if ($conn->query($insertQuery) === TRUE) {
                    $response['success'] = true;
                    $response['message'] = 'Announcement added successfully!';
                } else {
                    $response['message'] = 'Error: ' . $conn->error;
                }
            } else {
                $response['message'] = 'Error uploading file.';
            }
        } else {
            $response['message'] = 'File format not supported.';
        }
    } else {
        // If no file is selected, insert form data into database without the file
        $blogname = $_POST['blogname'];
        $blogcategory = $_POST['blogcategory'];
        $blogcontent = $_POST['blogcontent'];
        $authorname = $_POST['authorname'];

        $insertQuery = "INSERT INTO blog (title, category, content, author) 
                        VALUES ('$blogname', '$blogcategory', '$blogcontent' ,'$authorname')";

        // Execute the query
        if ($conn->query($insertQuery) === TRUE) {
            $response['success'] = true;
            $response['message'] = 'Announcement added successfully!';
        } else {
            $response['message'] = 'Error: ' . $conn->error;
        }
    }

    // Send JSON response
    echo json_encode($response);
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
                      
                        <div class="card card-primary">
                            <div class="header-card">
                                <h3><i class="fas fa-keyboard"></i> Add your Blogs Here</h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <form method="post" action="" enctype="multipart/form-data" id="announcementForm">
    <div class="card-body">
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="announcementname">Title of Blog</label>
                <input type="text" class="form-control" id="blogname" name="blogname" placeholder="Enter Title of Blog" required>
            </div>
            <div class="form-group col-md-6">
                <label for="category">Category</label>
                <input type="text" class="form-control" id="blogcategory" name="blogcategory" placeholder="Enter Blog Category" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="announcementname">Author</label>
                <input type="text" class="form-control" id="authorname" name="authorname" placeholder="Enter Name of Author" required>
                
            </div>
            <div class="input-group mb-3">
  <div class="input-group-prepend">
    <span class="input-group-text">Upload</span>
  </div>
  <div class="custom-file">
    <input type="file" class="custom-file-input" id="inputGroupFile01" name="blogpict">
    <label class="custom-file-label" for="inputGroupFile01">Choose file</label>
  </div>
</div>
           
        </div>
        
        <div id="editor" name="content">
        </div>
        <input type="hidden" id="editorContent" name="blogcontent">
    </div>
    <div class="card-footer">
        <button type="submit" class="btn btn-primary" name="blogsubmit">Submit</button>
    </div>
</form>

<!-- Include the Quill library -->
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.1/dist/quill.js"></script>

<!-- Initialize Quill editor -->
<script>
  const quill = new Quill('#editor', {
    theme: 'snow'
  });

  // Add an event listener to the form submission
  document.getElementById('announcementForm').addEventListener('submit', function(event) {
    // Get the HTML content from the Quill editor
    const editorContent = quill.root.innerHTML;

    // Set the HTML content to a hidden input field
    document.getElementById('editorContent').value = editorContent;
  });
</script>

<!-- Add a hidden input field to store the content from the Quill editor -->
<input type="hidden" id="editorContent" name="content">

<link href="https://cdn.jsdelivr.net/npm/quill@2.0.1/dist/quill.snow.css" rel="stylesheet" />



                                <!-- /.card-body -->

                                
                        </div>
                        <!-- /.card -->


                        <div class="card">
    <br>
    <br>
    <section class="content">
        <div class="container-fluid">
            <div class="container">
                <h2>Blog Posts</h2>
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Author</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody><?php



                        $query = "SELECT * FROM blog";
                        $result = mysqli_query($conn, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . $row['title'] . "</td>";
                            echo "<td>" . $row['category'] . "</td>";
                            echo "<td>" . $row['created_at'] . "</td>";
                            echo "<td>" . $row['author'] . "</td>";
                            echo "<td>";
                            echo "<button class='btn btn-danger' onclick='deleteBlogPost(" . $row['id'] . ")'><i class='fas fa-trash'></i> Delete</button>";
                            echo "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<script>
    function deleteBlogPost(id) {
        if (confirm("Are you sure you want to delete this member?")) {
                window.location.href = 'delete_blog.php?id=' + id;
            }
    }
</script>

                    </div>
                    <!--/.col (left) -->

                </div>
                <!-- /.row -->
             
            </div><!--/. container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <!-- Control Sidebar -->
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



<?php include('includes/footer.php'); ?>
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
    function deleteMembership(id) {
        if (confirm("Are you sure you want to delete this membership type?")) {
            window.location.href = 'delete_membership.php?id=' + id;
        }
    }
</script>
</body>
</html>
