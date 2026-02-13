<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <script src="https://kit.fontawesome.com/7aac2bd679.js" crossorigin="anonymous"></script>
</head>



<?php
// $pages = array(
//     'dashboard.php',
//     'members_list.php',
//     'add_type.php',
//     'view_type.php'
//     // Add other page names here
// );

$current_page = basename($_SERVER['PHP_SELF']);

$countQuery = "SELECT COUNT(*) as total_types FROM membership_types";
$countResult = $conn->query($countQuery);

if ($countResult && $countResult->num_rows > 0) {
    $totalCount = $countResult->fetch_assoc()['total_types'];
} else {
    $totalCount = 0;
}
?>
 
 
 <!-- Main Sidebar Container -->
 <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="./dashboard.php" class="brand-link">
    <img src="<?php echo getLogoUrl(); ?>" alt="Logo" class="brand-image img-circle elevation-3">
    <span class="brand-text font-weight-light"><?php echo getSystemName(); ?></span>
</a>

<?php
function getSystemName()
{
    global $conn;

    $systemNameQuery = "SELECT system_name FROM settings";
    $systemNameResult = $conn->query($systemNameQuery);

    if ($systemNameResult->num_rows > 0) {
        $systemNameRow = $systemNameResult->fetch_assoc();
        return $systemNameRow['system_name'];
    } else {
        return 'CodeAstro';
    }
}

function getLogoUrl()
{
    global $conn;

    $logoQuery = "SELECT logo FROM settings";
    $logoResult = $conn->query($logoQuery);

    if ($logoResult->num_rows > 0) {
        $logoRow = $logoResult->fetch_assoc();
        return $logoRow['logo'];
    } else {
        return 'dist/img/ATS-PUPMB-LOGO.png';
    }
}
?>

    <!-- Sidebar -->
    <div style="background-color: rgb(185, 0, 46);" class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <!--<div class="image">
          <img src="dist/img/ATS-PUPMB-LOGO.png" class="img-circle elevation-2" alt="User Image">
        </div>-->
        <div class="info">
          <a href="#" class="d-block">Administrator</a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="dashboard.php" class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>





          
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link <?php echo ($current_page == 'add_type.php' || $current_page == 'view_type.php' || $current_page == 'edit_type.php') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-th-list"></i>
              <p>
                Manage Course
                <i class="fas fa-angle-left right"></i>
                <!-- <span class="badge badge-info right"><?php echo $totalCount; ?></span> -->
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="add_type.php" class="nav-link">
                  <i class="fas fa-circle-notch nav-icon"></i>
                  <p>Add New</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="view_type.php" class="nav-link">
                  <i class="fas fa-circle-notch nav-icon"></i>
                  <p>View and Manage</p>
                </a>
              </li>
            </ul>
          </li>








          
        
          <li class="nav-item">
            <a href="add_members.php" class="nav-link <?php echo ($current_page == 'add_members.php') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-users"></i>
              <p>Add Members</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="manage_members.php" class="nav-link <?php echo ($current_page == 'manage_members.php' || $current_page == 'edit_member.php' || $current_page == 'memberProfile.php') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-users-cog"></i>
              <p>Manage Members</p>
            </a>
          </li>

          <!----Edited by Drex---->

        







          <li class="nav-item has-treeview">
    <a href="#" class="nav-link <?php echo ($current_page == 'event_manager.php' || $current_page == 'event_manager.php.php' || $current_page == 'announcement.php') ? 'active' : ''; ?>">
    <i class="nav-icon fas fa-users"></i>
        <p>
          Activity Manager
            <i class="fas fa-angle-left right"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="announcement.php" class="nav-link <?php echo ($current_page == 'notification.php') ? 'active' : ''; ?>">
                <i class="fas fa-circle-notch nav-icon"></i>
                <p>Events</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="blog.php" class="nav-link <?php echo ($current_page == 'notification.php') ? 'active' : ''; ?>">
                <i class="fas fa-circle-notch nav-icon"></i>
                <p>Blogs</p>
            </a>
        </li>
    </ul>
</li>










<li class="nav-item has-treeview">
    <a href="#" class="nav-link <?php echo ($current_page == 'list_renewal.php' || $current_page == 'renew.php' || $current_page == 'notification.php') ? 'active' : ''; ?>">
        <i class="nav-icon fas fa-undo"></i>
        <p>
            Renewal & Notification
            <i class="fas fa-angle-left right"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="list_renewal.php" class="nav-link <?php echo ($current_page == 'list_renewal.php' || $current_page == 'renew.php') ? 'active' : ''; ?>">
                <i class="fas fa-circle-notch nav-icon"></i>
                <p>Renewal</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="notification.php" class="nav-link <?php echo ($current_page == 'notification.php') ? 'active' : ''; ?>">
                <i class="fas fa-circle-notch nav-icon"></i>
                <p>Notification</p>
            </a>
        </li>
    </ul>
</li>



          <li class="nav-item has-treeview">
    <a href="#" class="nav-link <?php echo ($current_page == 'report.php' || $current_page == 'revenue_report.php') ? 'active' : ''; ?>">
        <i class="nav-icon fas fa-file-invoice"></i>
        <p>
            Reports
            <i class="fas fa-angle-left right"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="report.php" class="nav-link <?php echo ($current_page == 'report.php') ? 'active' : ''; ?>">
                <i class="fas fa-circle-notch nav-icon"></i>
                <p>Membership Report</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="revenue_report.php" class="nav-link <?php echo ($current_page == 'revenue_report.php') ? 'active' : ''; ?>">
                <i class="fas fa-circle-notch nav-icon"></i>
                <p>Revenue Report</p>
            </a>
        </li>
    </ul>
</li>






          <li class="nav-item">
            <a href="settings.php" class="nav-link <?php echo ($current_page == 'settings.php') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-cogs"></i>
              <p>Settings</p>
            </a>
          </li>

<li class="nav-item has-treeview">
    <a href="#" class="nav-link <?php echo ($current_page == 'usermanual.php') ? 'active' : ''; ?>">
        <i style="margin-right: 10px; margin-left: 3px; " class="fa-solid fa-book"></i>
        <p>
            Help and Support
            <i class="fas fa-angle-left right"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="system_guide.php" class="nav-link <?php echo ($current_page == 'system_guide.php') ? 'active' : ''; ?>">
                <i class="fas fa-circle-notch nav-icon"></i>
                <p>System Guide</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="usermanual.php" class="nav-link <?php echo ($current_page == 'usermanual.php') ? 'active' : ''; ?>">
                <i class="fas fa-circle-notch nav-icon"></i>
                <p>Help and Support</p>
            </a>
        </li>
        <!-- Add more dropdown items here if needed -->
    </ul>
</li>


          <li class="nav-item">
            <a href="logout.php" class="nav-link <?php echo ($current_page == 'logout.php') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-power-off"></i>
              <p>Logout</p>
            </a>
          </li>

        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>