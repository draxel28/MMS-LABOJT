<!-- Navbar -->
<nav style="background-color: rgb(185, 0, 46);" class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i style="color: white;" class="fas fa-bars"></i></a>
        </li>
    </ul>

    <!-- Current date and time with seconds ticking -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <span id="currentDateTime" style="color: white; padding: 10px; font-size: 18px;"></span>
        </li>
    </ul>
</nav>
<!-- /.navbar -->

<script>
    // Function to update current date and time with seconds ticking
    function updateDateTime() {
        var now = new Date();
        var day = now.toLocaleString('default', { weekday: 'long' });
        var month = now.toLocaleString('default', { month: 'long' });
        var date = now.getDate();
        var year = now.getFullYear();
        var hours = now.getHours();
        var minutes = now.getMinutes();
        var seconds = now.getSeconds();

        var timeFormat = hours >= 12 ? 'PM' : 'AM';
        hours = hours % 12;
        hours = hours ? hours : 12; // Handle midnight (12 AM)
        minutes = minutes < 10 ? '0' + minutes : minutes;
        seconds = seconds < 10 ? '0' + seconds : seconds;

        var currentTime = day + ', ' + month + ' ' + date + ', ' + year + ' - ' + hours + ':' + minutes + ':' + seconds + ' ' + timeFormat;
        document.getElementById('currentDateTime').textContent = currentTime;
    }

    // Update time every second
    setInterval(updateDateTime, 1000);

    // Call initially to display immediately
    updateDateTime();
</script>
