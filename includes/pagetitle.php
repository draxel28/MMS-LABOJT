  <!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <?php
                
                if (strpos($_SERVER['REQUEST_URI'], 'add_members.php') !== false) {
                    $pageTitle = 'Add Members';
                } elseif (strpos($_SERVER['REQUEST_URI'], 'user_addself.php') !== false) {
                    $pageTitle = 'Add Members';
                } elseif (strpos($_SERVER['REQUEST_URI'], 'view_type.php') !== false) {
                    $pageTitle = 'Manage Course';
                }   elseif (strpos($_SERVER['REQUEST_URI'], 'event_manager.php') !== false) {
                  $pageTitle = 'Event Manager';
              }    elseif (strpos($_SERVER['REQUEST_URI'], 'announcement.php') !== false) {
                $pageTitle = 'Announcements & Blog';
            }  
                
                elseif (strpos($_SERVER['REQUEST_URI'], 'renew.php') !== false) {
                    $pageTitle = 'Renew Membership';
                }  elseif (strpos($_SERVER['REQUEST_URI'], 'notification.php') !== false) {
                    $pageTitle = 'Notify Them';
                } elseif (strpos($_SERVER['REQUEST_URI'], 'edit_member.php') !== false) {
                  $pageTitle = 'Edit Members';
                } elseif (strpos($_SERVER['REQUEST_URI'], 'edit_type.php') !== false) {
                  $pageTitle = 'Edit Course';
                } elseif (strpos($_SERVER['REQUEST_URI'], 'list_renewal.php') !== false) {
                  $pageTitle = 'Renewal';
                } elseif (strpos($_SERVER['REQUEST_URI'], 'manage_members.php') !== false) {
                  $pageTitle = 'Manage Members';
                } elseif (strpos($_SERVER['REQUEST_URI'], 'memberProfile.php') !== false) {
                  $pageTitle = 'Member Profile';
                } elseif (strpos($_SERVER['REQUEST_URI'], 'print_membership_card.php') !== false) {
                  $pageTitle = 'Print Membership';
                } elseif (strpos($_SERVER['REQUEST_URI'], 'revenue_report.php') !== false) {
                  $pageTitle = 'Revenue Report';
                } elseif (strpos($_SERVER['REQUEST_URI'], 'report.php') !== false) {
                  $pageTitle = 'Membership Report';
                } elseif (strpos($_SERVER['REQUEST_URI'], 'settings.php') !== false) {
                  $pageTitle = 'Settings';
                } elseif (strpos($_SERVER['REQUEST_URI'], 'add_type.php') !== false) {
                  $pageTitle = 'Add Course';
                } elseif (strpos($_SERVER['REQUEST_URI'], 'dashboard.php') !== false) {
                  $pageTitle = 'ATS Membership Dashboard';
                } elseif (strpos($_SERVER['REQUEST_URI'], 'user_dashboard.php') !== false) {
                  $pageTitle = 'Users Dashboard';
                } elseif (strpos($_SERVER['REQUEST_URI'], 'usermanual.php') !== false) {
                  $pageTitle = 'Help and Support';
                } elseif (strpos($_SERVER['REQUEST_URI'], 'system_guide.php') !== false) {
                  $pageTitle = 'System Guide';
                } elseif (strpos($_SERVER['REQUEST_URI'], 'user_dashboard.php') !== false) {
                  $pageTitle = 'User Dashboard';
                }
                elseif (strpos($_SERVER['REQUEST_URI'], 'blog.php') !== false) {
                  $pageTitle = 'Announcements and Blogs';
                }
                
                
                echo '<h1 class="m-0 text-dark">' . $pageTitle . '</h1>';
                ?>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="./dashboard.php">Home</a></li>
                    <li class="breadcrumb-item active"><?php echo $pageTitle; ?></li>
                </ol>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->
