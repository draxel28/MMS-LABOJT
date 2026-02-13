<?php
include('includes/config.php');



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Handle insertion of membership types if needed
}


?>


<?php include('includes/header.php');?>
<head>
<style>
     .calendar-container {
    margin-top: 30px;
    background-color: #fff;
    border-radius: 15px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    padding: 20px;
}

.calendar h3 {
    font-size: 24px;
    color: #333;
    margin-bottom: 20px;
}

.month-navigation {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 10px;
}

#prevMonth,
#nextMonth {
    background-color: #f0f0f0;
    border: none;
    padding: 5px 10px;
    font-size: 16px;
    cursor: pointer;
}

#prevMonth:hover,
#nextMonth:hover {
    background-color: #f0f0f0;
}

.month {
    text-align: center;
}

table {
    width: 100%;
    border-collapse: collapse;
}

table th,
table td {
    padding: 10px;
    width: 14.28%; /* 100% divided by 7 days */
    text-align: center;
    border: 1px solid #ddd;
}

table th {
    background-color: #f0f0f0;
    font-weight: bold;
}

table td.current-date {
    background-color: #a0dca0; /* Green color for current date */
}

table td:hover {
    background-color: #f9f9f9;
} 
</style>
</head>


    <body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
  

    <div class="wrapper">
        <?php include('includes/nav.php');?>
        <?php include('includes/user_sidebar.php');?>
        <div class="content-wrapper">
            <?php include('includes/pagetitle.php');?>
            <section class="content">
                <div class="container-fluid">

                <section class="py-5">
	

 <div class="row">
			

       




			<div class="col-md-6">
			
		</div>
	</div>





<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
    
    <div class="container">
      <header class="blog-header py-3">
    
      </header>
    
    </div>
    
    
    <main class="container">
    <div class="p-4 p-md-5 mb-4 text-white rounded bg-dark text-primary" style="background: linear-gradient(to right, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0)), url(uploads/PUP1.jpg); background-repeat: no-repeat; background-size: cover; color: black;">
  <div class="col-md-6 px-0">
    <h1 class="display-4 fst-italic text-white">Polytechnic University of the Philippines -Maragondon Campus Blog</h1>
    <p class="lead my-3 text-white">Hello mga iska, here is the newly created blogging site exclusive for the PUP-MC students, here you can find campus-related blogs, news, or maybe upcoming events that will be held to our sintang paaralan.</p>
    
  </div>
</div>



<!-- Modal -->
<div class="modal fade" id="announcementModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="announcementContent">
        <!-- Modal content will be dynamically populated here -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<div class="row mb-2">
<?php
  $query = "SELECT * FROM announcement ORDER BY created_at DESC";
  $result = mysqli_query($conn, $query);

  $events = array();
  if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
      $announcementId = $row['id'];
      $imageSrc = $row['photo'];
      $title = $row['Title'];
      $link = $row['Category'];
      $content = $row['content'];
      $dateofEvent = $row['dateofEvent'];
      $time = $row['created_at'];
      $month = date('F j', strtotime($time));
      
      $events[] = array(
        'id' => $announcementId,
        'title' => $title,
        'date' => $dateofEvent
      );
  ?>
      <div class="col-md-6 p-3">
        <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250">
          <div class="col p-4 d-flex flex-column position-static">
            <strong class="d-inline-block mb-2 text-primary"><?php echo $link; ?></strong>
            <h3 class="mb-0"><?php echo $title; ?></h3>
            <div class="mb-1 text-muted"><?php echo $time; ?></div>
            <!-- Update the "Continue reading" link to include data attributes -->
            <a href="#" class="stretched-link announcement-link" data-toggle="modal" data-target="#announcementModal" data-announcement-id="<?php echo $announcementId; ?>">Continue reading</a>
          </div>
          <div class="col-auto d-none d-lg-block p-2">
            <img src="uploads/<?php echo $imageSrc; ?>" alt="Thumbnail" width="250PX" height="200PX">
          </div>
        </div>
      </div>
  <?php
    }
  } else {
    ?>


    <div id="carouselExampleControls" class="carousel slide" data-ride="carousel" data-interval="5000">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img class="d-inline" src="AESorg.png" alt="First slide" width= "560px" height="200px">
      <img class="d-inline" src="AEESorg.png" alt="First slide" width= "560px" height="200px">
    </div>
    <div class="carousel-item">
    <img class="d-inline" src="ATSorg.jpg" alt="First slide" width= "560px" height="200px">
      <img class="d-inline" src="CESSheartheart.jpg" alt="First slide" width= "560px" height="200px">
    </div>
    <div class="carousel-item">
    <img class="d-inline" src="JIECEPorg.jpg" alt="First slide" width= "560px" height="200px">
      <img class="d-inline" src="JPIAorg.jpg" alt="First slide" width= "560px" height="200px">
    </div>
    <div class="carousel-item">
    <img class="d-inline" src="JPMAPorg.jpg" alt="First slide" width= "560px" height="200px">
      <img class="d-inline" src="JPSMEorg.png" alt="First slide" width= "560px" height="200px">
    </div>
  </div>
  <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="sr-only ">Next</span>
  </a>
</div>

    <?php
  }
  ?>
</div>

<script>
 
  var announcements = {
    <?php
    $query = "SELECT * FROM announcement";
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)) {
      echo "{$row['id']}: " . json_encode($row) . ",";
    }
    ?>
  };

  // Add click event listener to all "Continue reading" links
  var announcementLinks = document.querySelectorAll('.announcement-link');
  announcementLinks.forEach(function(link) {
    link.addEventListener('click', function(event) {
      event.preventDefault(); // Prevent default link behavior

      var announcementId = this.getAttribute('data-announcement-id');

      // Fetch the specific announcement based on ID
      var announcement = announcements[announcementId];

      // Populate the modal with the content of the announcement
      var modalTitle = document.querySelector('.modal-title');
      var modalContent = document.getElementById('announcementContent');
      modalTitle.textContent = announcement['Title'];
      modalContent.innerHTML = `
        <div class="card mb-3">
          <img class="card-img-top" src="uploads/${announcement['photo']}" alt="Thumbnail" width="200PX" height="150PX">
          <div class="card-body">
            <h5 class="card-title">${announcement['Title']}</h5>
            <p class="card-text">${announcement['content']}</p>
            <p class="card-text"><small class="text-muted">${announcement['created_at']}</small></p>
          </div>
        </div>
      `;
    });
  });
</script>





















 






    
      <div class="row g-5">
        <div class="col-md-8">
          <h3 class="pb-4 mb-4 fst-italic border-bottom" style="font-weight: normal;">
            
          </h3>
    
        

          <?php
$query = "SELECT * FROM blog ORDER BY created_at DESC LIMIT 10";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
     
        $title = $row['title'];
        $category = $row['category'];
        $content = $row['content'];
        $author = $row['author'];
        $time = $row['created_at'];
        $photo = $row['blogpict'];  
        $month = date('F j', strtotime($time));
?>

        <article class="blog-post">
            <h2 class="blog-post-title " style="font-weight: 400; "><?php echo $title ?></h2>
            <p class="blog-post-meta"><?php echo $time ?> by <a href="#"><?php echo $author ?></a></p>
            <?php if (!empty($photo)): ?>
                <div class="col-auto d-none d-lg-block p-2">
                    <img src="uploads/<?php echo $photo; ?>" alt="Thumbnail" width="650PX" height="300PX">
                </div>
            <?php endif; ?>
            <p><?php echo $content ?></p>
            <hr>
        </article>

    <?php
        }
  
    } else {
      ?><iframe width="630" height="400" src="https://www.youtube.com/embed/Wl22TkjLH44?si=D51SbiMUQzviscuz" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe><?php
    }

?>




<div class="calendar-container">
                        <div class="calendar">
                            <h3>Events Calendar</h3>
                            <div class="month-navigation">
                                <button id="prevMonth">Previous</button>
                                <div class="month" id="monthYear"></div>
                                <button id="nextMonth">Next</button>
                            </div>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Sun</th>
                                        <th>Mon</th>
                                        <th>Tue</th>
                                        <th>Wed</th>
                                        <th>Thu</th>
                                        <th>Fri</th>
                                        <th>Sat</th>
                                    </tr>
                                </thead>
                                <tbody id="calendarBody"></tbody>
                            </table>
                        </div>
                    </div>

                    <script>
    const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
    let currentDate = new Date();

    document.getElementById('prevMonth').addEventListener('click', () => {
        currentDate.setMonth(currentDate.getMonth() - 1);
        renderCalendar();
    });

    document.getElementById('nextMonth').addEventListener('click', () => {
        currentDate.setMonth(currentDate.getMonth() + 1);
        renderCalendar();
    });

    function renderCalendar() {
        const month = currentDate.getMonth();
        const year = currentDate.getFullYear();
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        
        document.getElementById('monthYear').textContent = `${monthNames[month]} ${year}`;
        
        const calendarBody = document.getElementById('calendarBody');
        calendarBody.innerHTML = '';
        
        let date = 1;
        for (let i = 0; i < 6; i++) {
            const row = document.createElement('tr');
            for (let j = 0; j < 7; j++) {
                const cell = document.createElement('td');
                if (i === 0 && j < firstDay) {
                    cell.classList.add('empty');
                } else if (date > daysInMonth) {
                    cell.classList.add('empty');
                } else {
                    cell.textContent = date;
                    date++;
                }
                row.appendChild(cell);
            }
            calendarBody.appendChild(row);
        }
    }

    renderCalendar();
</script>






<br><br>








          
              
    
         
<!--   
<nav class="blog-pagination" aria-label="Pagination">
    <a class="btn btn-outline-primary" href="#" id="olderBtn">Older</a>
    <a class="btn btn-outline-secondary" href="#" id="newerBtn">Newer</a>
</nav>
  -->

<script>
    
    document.getElementById("olderBtn").addEventListener("click", function(event) {
        event.preventDefault(); 
        // Send AJAX request to fetch older data
        fetch('fetch_older_data.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById("blogPostsContainer").innerHTML = data;
            })
            .catch(error => console.error('Error fetching older data:', error));
    });

    document.getElementById("newerBtn").addEventListener("click", function(event) {
        event.preventDefault(); r

        fetch('fetch_newer_data.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById("blogPostsContainer").innerHTML = data;
            })
            .catch(error => console.error('Error fetching newer data:', error));
    });
</script>

    
        </div>
    
        <div class="col-md-4">
          <div class="position-sticky" style="top: 2rem;">
            <div class="p-4 mb-3 bg-light rounded">
              <h4 class="fst-italic">About</h4>
              <p class="mb-0">The Forum is the main publication organization inside the PUP-MC. They post some blogs, and some types of literature.</p>
            </div>
    
            <div class="p-4">
              <h4 class="fst-italic">Older Events</h4>
              <ol class="list-unstyled mb-0">
                


   

<?php
$query = "SELECT * FROM announcement ORDER BY created_at DESC LIMIT 8 ";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $announcementId = $row['id'];
        $imageSrc = $row['photo'];
        $title = $row['Title'];
        $link = $row['Category'];
        $content = $row['content'];
        $time = $row['created_at'];
        $month = date('F j Y', strtotime($time));
?>

<a href="#" class="stretched-link announcement-link" data-toggle="modal" data-target="#announcementModal" data-announcement-id="<?php echo $announcementId; ?>"><li><?php echo $title?> : <?php echo $time; ?></li></a>



<?php
        }
    } else {
        echo "No data found";
    }
    ?>




              </ol>
            </div>
    
            <div class="p-4">
              <h4 class="fst-italic">Elsewhere</h4>
              <ol class="list-unstyled">
                <li><a href="#">Github</a></li>
                <li><a href="#">Instagram</a></li>
                <li><a href="#">Facebook</a></li>
              </ol>
            </div>
          </div>
        </div>
      </div>
    
    </main>
    
    <footer class="blog-footer">
      
        <a href="#">Back to top</a>
      
    </footer>
    







































































            
                
                    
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

    </script>




</body>
</html>
