<?php
include('includes/config.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

?>

<?php include('includes/header.php');?>

<style>

    html {
        scroll-behavior: smooth;
    }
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

    .pass_email{
        display: flex;
    }
    .pass_email form{
        width: 50%;
    }

    .link{
        background-color: transparent;
        transition: 0.2s;
        padding-left: 10px;
        padding-top: 3px;
        padding-bottom: 3px;
    }

    .links .link a{
        list-style-type: none;
        text-decoration: none;
        color: black;
        font-size: 17px;

    }


    .link:hover{
        background-color: rgb(185, 0, 46);
        color: white;
    }
    .link a:hover{
        color: white;
    }

    .container{
        background-color: transparent;
        padding: 20px;
    }

    .id_container{
        background: rgba(238,238,238,0.6);
        -webkit-backdrop-filter: blur(11px);
        backdrop-filter: blur(11px);
        border: 1px solid rgba(238,238,238,0.3);
        border-radius: 15px;
        padding: 10px;
        -webkit-box-shadow: 0 1px 8px 0.5px #535353;
        -moz-box-shadow: 0 1px 8px 0.5px #535353;
        box-shadow: 0 1px 8px 0.5px #535353;
    }

    .id_container h1{
        text-align: center;
        font-size: 30px;
    }

    .img_container{
        width: 100%;
    }

    .img_container img{
        width: 70%;
        border-radius: 10px;
        margin: auto;
        display: block;

    }


    hr{
        border: 1px solid gray;
    }
    .text_container{
        padding: 10px;
    }

    .back-to-top {
        position: fixed;
        bottom: 60px;
        right: 20px;
        display: none;
        background-color: rgb(185, 0, 46);
        color: #fff;
        padding: 10px 20px;
        border-radius: 5px;
        text-decoration: none;
        transition: .2s;
    }

    .back-to-top:hover {
        opacity: .9;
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

                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="header-card">
                                
                                <h3><i style="margin-right: 5px; margin-left: 3px; " class="fa-solid fa-book"></i>System Guide</h3>
                            </div>
                            <form method="post" action="" class="links" >
                                <div class="link">
                                    <a href="#login">Login Page</a>
                                </div>
                                <div class="link">
                                    <a href="#dashboard">Dashboard Page</a>
                                </div>
                                <div class="link">
                                    <a href="#add-course">Add New Course</a>
                                </div>
                                <div class="link">
                                    <a href="#manage-course">View and Manage Course</a>
                                </div>
                                <div class="link">
                                    <a href="#add-member">Add Member</a>
                                </div>
                                <div class="link">
                                    <a href="#manage-member">Manage Member</a>
                                </div>
                                <div class="link">
                                    <a href="#renewal">Renewal</a>
                                </div>
                                <div class="link">
                                    <a href="#notification">Notification</a>
                                </div>
                                <div class="link">
                                    <a href="#membership-report">Membership Report</a>
                                </div>
                                <div class="link">
                                    <a href="#revenue-report">Revenue Report</a>
                                </div>
                                <div class="link">
                                    <a href="#settings">Settings</a>
                                </div>
                                <div class="link">
                                    <a href="#system-guide">System Guide</a>
                                </div>
                                <div class="link">
                                    <a href="#help-support">Help and Support</a>
                                </div>
                                <hr>
                                
                                <div class="container">
                                    <div class="id_container" id="login">
                                    <!-- Login Page Content Here -->
                                    <h1>Login Page</h1>
                                    <div class="img_container">
                                        <img src="./dist/img/login.JPG" alt="">
                                    </div>
                                    <hr>
                                    <div class="text_container">
                                        <p>A login page is a web page that serves as the entry point for users to access a secure area or service on a website or application. It typically consists of a form where users input their credentials, such as username and password, to authenticate their identity. Once authenticated, users gain access to their personalized accounts or restricted content.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="container">
                                    <div class="id_container" id="dashboard">
                                    <!-- Login Page Content Here -->
                                    <h1>Dashboard</h1>
                                    <div class="img_container">
                                        <img src="./dist/img/dashboard.JPG" alt="">
                                    </div>
                                    <hr>
                                    <div class="text_container">
                                        <p>A dashboard is a user interface component that provides a visual overview of important information, data, or key performance indicators (KPIs) in a centralized and easily digestible format. It typically displays charts, graphs, tables, and other data visualization elements to help users monitor, analyze, and interpret data relevant to their goals or objectives. Dashboards are commonly used in various applications and platforms, including business intelligence tools, project management software, and online services, to offer users a comprehensive snapshot of their data and facilitate informed decision-making.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="container">
                                    <div class="id_container" id="add-course">
                                    <!-- Login Page Content Here -->
                                    <h1>Add Course</h1>
                                    <div class="img_container">
                                        <img src="./dist/img/dashboard.JPG" alt="">
                                    </div>
                                    <hr>
                                    <div class="text_container">
                                        <p>A dashboard is a user interface component that provides a visual overview of important information, data, or key performance indicators (KPIs) in a centralized and easily digestible format. It typically displays charts, graphs, tables, and other data visualization elements to help users monitor, analyze, and interpret data relevant to their goals or objectives. Dashboards are commonly used in various applications and platforms, including business intelligence tools, project management software, and online services, to offer users a comprehensive snapshot of their data and facilitate informed decision-making.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="container">
                                    <div class="id_container" id="manage-course">
                                    <!-- Login Page Content Here -->
                                    <h1>View and Manage Course</h1>
                                    <div class="img_container">
                                        <img src="./dist/img/dashboard.JPG" alt="">
                                    </div>
                                    <hr>
                                    <div class="text_container">
                                        <p>A dashboard is a user interface component that provides a visual overview of important information, data, or key performance indicators (KPIs) in a centralized and easily digestible format. It typically displays charts, graphs, tables, and other data visualization elements to help users monitor, analyze, and interpret data relevant to their goals or objectives. Dashboards are commonly used in various applications and platforms, including business intelligence tools, project management software, and online services, to offer users a comprehensive snapshot of their data and facilitate informed decision-making.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="container">
                                    <div class="id_container" id="add-member">
                                    <!-- Login Page Content Here -->
                                    <h1>Add Member</h1>
                                    <div class="img_container">
                                        <img src="./dist/img/dashboard.JPG" alt="">
                                    </div>
                                    <hr>
                                    <div class="text_container">
                                        <p>A dashboard is a user interface component that provides a visual overview of important information, data, or key performance indicators (KPIs) in a centralized and easily digestible format. It typically displays charts, graphs, tables, and other data visualization elements to help users monitor, analyze, and interpret data relevant to their goals or objectives. Dashboards are commonly used in various applications and platforms, including business intelligence tools, project management software, and online services, to offer users a comprehensive snapshot of their data and facilitate informed decision-making.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="container">
                                    <div class="id_container" id="manage-member">
                                    <!-- Login Page Content Here -->
                                    <h1>Manage Member</h1>
                                    <div class="img_container">
                                        <img src="./dist/img/dashboard.JPG" alt="">
                                    </div>
                                    <hr>
                                    <div class="text_container">
                                        <p>A dashboard is a user interface component that provides a visual overview of important information, data, or key performance indicators (KPIs) in a centralized and easily digestible format. It typically displays charts, graphs, tables, and other data visualization elements to help users monitor, analyze, and interpret data relevant to their goals or objectives. Dashboards are commonly used in various applications and platforms, including business intelligence tools, project management software, and online services, to offer users a comprehensive snapshot of their data and facilitate informed decision-making.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="container">
                                    <div class="id_container" id="renewal">
                                    <!-- Login Page Content Here -->
                                    <h1>Renewal</h1>
                                    <div class="img_container">
                                        <img src="./dist/img/dashboard.JPG" alt="">
                                    </div>
                                    <hr>
                                    <div class="text_container">
                                        <p>A dashboard is a user interface component that provides a visual overview of important information, data, or key performance indicators (KPIs) in a centralized and easily digestible format. It typically displays charts, graphs, tables, and other data visualization elements to help users monitor, analyze, and interpret data relevant to their goals or objectives. Dashboards are commonly used in various applications and platforms, including business intelligence tools, project management software, and online services, to offer users a comprehensive snapshot of their data and facilitate informed decision-making.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="container">
                                    <div class="id_container" id="notification">
                                    <!-- Login Page Content Here -->
                                    <h1>Notification</h1>
                                    <div class="img_container">
                                        <img src="./dist/img/dashboard.JPG" alt="">
                                    </div>
                                    <hr>
                                    <div class="text_container">
                                        <p>A dashboard is a user interface component that provides a visual overview of important information, data, or key performance indicators (KPIs) in a centralized and easily digestible format. It typically displays charts, graphs, tables, and other data visualization elements to help users monitor, analyze, and interpret data relevant to their goals or objectives. Dashboards are commonly used in various applications and platforms, including business intelligence tools, project management software, and online services, to offer users a comprehensive snapshot of their data and facilitate informed decision-making.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="container">
                                    <div class="id_container" id="membership-report">
                                    <!-- Login Page Content Here -->
                                    <h1>Membership Report</h1>
                                    <div class="img_container">
                                        <img src="./dist/img/dashboard.JPG" alt="">
                                    </div>
                                    <hr>
                                    <div class="text_container">
                                        <p>A dashboard is a user interface component that provides a visual overview of important information, data, or key performance indicators (KPIs) in a centralized and easily digestible format. It typically displays charts, graphs, tables, and other data visualization elements to help users monitor, analyze, and interpret data relevant to their goals or objectives. Dashboards are commonly used in various applications and platforms, including business intelligence tools, project management software, and online services, to offer users a comprehensive snapshot of their data and facilitate informed decision-making.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="container">
                                    <div class="id_container" id="revenue-report">
                                    <!-- Login Page Content Here -->
                                    <h1>Revenue Report</h1>
                                    <div class="img_container">
                                        <img src="./dist/img/dashboard.JPG" alt="">
                                    </div>
                                    <hr>
                                    <div class="text_container">
                                        <p>A dashboard is a user interface component that provides a visual overview of important information, data, or key performance indicators (KPIs) in a centralized and easily digestible format. It typically displays charts, graphs, tables, and other data visualization elements to help users monitor, analyze, and interpret data relevant to their goals or objectives. Dashboards are commonly used in various applications and platforms, including business intelligence tools, project management software, and online services, to offer users a comprehensive snapshot of their data and facilitate informed decision-making.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="container">
                                    <div class="id_container" id="settings">
                                    <!-- Login Page Content Here -->
                                    <h1>Settings</h1>
                                    <div class="img_container">
                                        <img src="./dist/img/dashboard.JPG" alt="">
                                    </div>
                                    <hr>
                                    <div class="text_container">
                                        <p>A dashboard is a user interface component that provides a visual overview of important information, data, or key performance indicators (KPIs) in a centralized and easily digestible format. It typically displays charts, graphs, tables, and other data visualization elements to help users monitor, analyze, and interpret data relevant to their goals or objectives. Dashboards are commonly used in various applications and platforms, including business intelligence tools, project management software, and online services, to offer users a comprehensive snapshot of their data and facilitate informed decision-making.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="container">
                                    <div class="id_container" id="system-guide">
                                    <!-- Login Page Content Here -->
                                    <h1>System Guide</h1>
                                    <div class="img_container">
                                        <img src="./dist/img/dashboard.JPG" alt="">
                                    </div>
                                    <hr>
                                    <div class="text_container">
                                        <p>A dashboard is a user interface component that provides a visual overview of important information, data, or key performance indicators (KPIs) in a centralized and easily digestible format. It typically displays charts, graphs, tables, and other data visualization elements to help users monitor, analyze, and interpret data relevant to their goals or objectives. Dashboards are commonly used in various applications and platforms, including business intelligence tools, project management software, and online services, to offer users a comprehensive snapshot of their data and facilitate informed decision-making.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="container">
                                    <div class="id_container" id="help-support">
                                    <!-- Login Page Content Here -->
                                    <h1>Help and Support</h1>
                                    <div class="img_container">
                                        <img src="./dist/img/dashboard.JPG" alt="">
                                    </div>
                                    <hr>
                                    <div class="text_container">
                                        <p>A dashboard is a user interface component that provides a visual overview of important information, data, or key performance indicators (KPIs) in a centralized and easily digestible format. It typically displays charts, graphs, tables, and other data visualization elements to help users monitor, analyze, and interpret data relevant to their goals or objectives. Dashboards are commonly used in various applications and platforms, including business intelligence tools, project management software, and online services, to offer users a comprehensive snapshot of their data and facilitate informed decision-making.</p>
                                    </div>
                                </div>

                                
                            </form>

                        </div>
                            
                    </div>
                </div>
            </div>
            
        </section>
    </div>

    <aside class="control-sidebar control-sidebar-dark">
    </aside>

    <footer class="main-footer">
    <strong> &copy; <?php echo date('Y');?> LabOJT@gmail.com</a> -</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Developed By</b> <a href="#">LabOJT</a>
    </div>
  </footer>
</div>



<?php include('includes/footer.php');?>



<a href="#" class="back-to-top">Back to Top</a>

<script>
    window.onscroll = function() {scrollFunction()};

    function scrollFunction() {
        if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
            document.querySelector('.back-to-top').style.display = "block";
        } else {
            document.querySelector('.back-to-top').style.display = "none";
        }
    }

    // Smooth scroll to top
    document.querySelector('.back-to-top').addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
</script>
</body>
<!-- Visit codeastro.com for more projects -->
</html>
