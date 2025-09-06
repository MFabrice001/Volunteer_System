<?php
  include "DBconnect.php";
  include "navbar.php";
?>

<!DOCTYPE html>
<html>
<head>
  <title>Events</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

  <style type="text/css">
    * {
      box-sizing: border-box;
    }
    
    body { 
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      transition: all 0.5s ease;
      margin: 0;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
    }
    
    /* Side Navigation Styling */
    .sidenav {
      height: 100%; 
      margin-top: 50px; 
      width: 0; 
      position: fixed; 
      z-index: 1000;
      top: 0; 
      left: 0; 
      background: linear-gradient(180deg, #2c3e50, #34495e);
      overflow-x: hidden;
      transition: 0.5s ease;
      padding-top: 60px;
      box-shadow: 5px 0 15px rgba(0,0,0,0.3);
    }
    
    .sidenav a {
      padding: 15px 8px 15px 32px; 
      text-decoration: none; 
      font-size: 18px;
      color: #bdc3c7; 
      display: block; 
      transition: all 0.3s ease;
      border-left: 4px solid transparent;
    }
    
    .sidenav a:hover { 
      color: white; 
      border-left: 4px solid #3498db;
      background: rgba(52, 152, 219, 0.1);
    }
    
    .sidenav .closebtn {
      position: absolute; 
      top: 0; 
      right: 25px; 
      font-size: 36px; 
      margin-left: 50px;
      color: #e74c3c;
      transition: color 0.3s ease;
    }
    
    .sidenav .closebtn:hover {
      color: #c0392b;
    }
    
    .profile-section {
      color: white; 
      margin: 20px 0; 
      padding: 20px;
      text-align: center;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    .img-circle { 
      border-radius: 50%;
      border: 4px solid rgba(255,255,255,0.3);
      transition: transform 0.3s ease;
    }
    
    .img-circle:hover {
      transform: scale(1.05);
    }
    
    .h {
      margin: 10px 0;
      border-radius: 8px;
      overflow: hidden;
      transition: all 0.3s ease;
    }
    
    .h:hover {
      background: linear-gradient(135deg, #3498db, #2980b9);
      transform: translateX(10px);
    }
    
    .h a {
      position: relative;
      overflow: hidden;
    }
    
    .h a::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s;
    }
    
    .h:hover a::before {
      left: 100%;
    }
    
    #main { 
      transition: margin-left 0.5s ease; 
      padding: 20px;
      position: relative;
    }
    
    /* Menu Button Styling */
    .menu-btn {
      background: linear-gradient(135deg, #3498db, #2980b9);
      color: white;
      border: none;
      padding: 12px 20px;
      border-radius: 25px;
      font-size: 16px;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
      margin-bottom: 30px;
    }
    
    .menu-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
    }
    
    /* Search and Join Forms */
    .action-forms {
      display: flex;
      justify-content: flex-end;
      gap: 20px;
      margin-bottom: 30px;
      flex-wrap: wrap;
    }
    
    .form-container {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      border: 1px solid rgba(255,255,255,0.3);
    }
    
    .form-control {
      width: 250px;
      height: 45px;
      padding: 12px 16px;
      border: 2px solid #e1e8ed;
      border-radius: 25px;
      font-size: 14px;
      transition: all 0.3s ease;
      margin-right: 10px;
    }
    
    .form-control:focus {
      outline: none;
      border-color: #3498db;
      box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
      transform: translateY(-2px);
    }
    
    .btn-action {
      background: linear-gradient(135deg, #1abc9c, #16a085);
      color: white;
      border: none;
      padding: 12px 24px;
      border-radius: 25px;
      cursor: pointer;
      transition: all 0.3s ease;
      font-weight: 600;
      box-shadow: 0 4px 15px rgba(22, 160, 133, 0.3);
    }
    
    .btn-action:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(22, 160, 133, 0.4);
      background: linear-gradient(135deg, #16a085, #1abc9c);
    }
    
    /* Page Title */
    .page-title {
      color: white;
      font-size: 2.5em;
      margin-bottom: 30px;
      text-align: center;
      font-weight: 300;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    
    /* Table Styling */
    .events-table {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(15px);
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 20px 40px rgba(0,0,0,0.1);
      border: 1px solid rgba(255,255,255,0.3);
    }
    
    .table {
      width: 100%;
      margin: 0;
      border-collapse: separate;
      border-spacing: 0;
    }
    
    .table th {
      background: linear-gradient(135deg, #3498db, #2980b9);
      color: white;
      padding: 20px;
      font-weight: 600;
      text-align: left;
      border: none;
      position: relative;
    }
    
    .table th::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 3px;
      background: linear-gradient(90deg, #e74c3c, #f39c12, #2ecc71);
    }
    
    .table td {
      padding: 18px 20px;
      border-bottom: 1px solid rgba(0,0,0,0.05);
      transition: all 0.3s ease;
      color: #2c3e50;
    }
    
    .table tr:hover td {
      background: rgba(52, 152, 219, 0.05);
      transform: scale(1.01);
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .table tr:nth-child(even) td {
      background: rgba(248, 249, 250, 0.5);
    }
    
    /* Status Messages */
    .status-message {
      padding: 15px 20px;
      border-radius: 10px;
      margin: 20px 0;
      font-weight: 600;
      animation: slideIn 0.5s ease;
    }
    
    .status-success {
      background: linear-gradient(135deg, #2ecc71, #27ae60);
      color: white;
      box-shadow: 0 4px 15px rgba(46, 204, 113, 0.3);
    }
    
    .status-error {
      background: linear-gradient(135deg, #e74c3c, #c0392b);
      color: white;
      box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
    }
    
    .no-results {
      text-align: center;
      padding: 40px;
      color: #7f8c8d;
      font-size: 1.2em;
      background: rgba(255, 255, 255, 0.9);
      border-radius: 15px;
      margin: 20px 0;
    }
    
    @keyframes slideIn {
      from { transform: translateX(-100%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }
    
    /* Responsive Design */
    @media screen and (max-width: 768px) {
      .action-forms {
        flex-direction: column;
        align-items: stretch;
      }
      
      .form-container {
        margin-bottom: 15px;
      }
      
      .form-control {
        width: 100%;
        margin-right: 0;
        margin-bottom: 10px;
      }
      
      .page-title {
        font-size: 2em;
      }
      
      .table th, .table td {
        padding: 12px;
        font-size: 14px;
      }
    }
    
    @media screen and (max-height: 450px) {
      .sidenav {padding-top: 15px;} 
      .sidenav a {font-size: 16px;}
    }
    
    /* Loading Animation */
    .loading-overlay {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.5);
      z-index: 9999;
      justify-content: center;
      align-items: center;
    }
    
    .spinner {
      width: 50px;
      height: 50px;
      border: 5px solid #f3f3f3;
      border-top: 5px solid #3498db;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>
</head>
<body>
  <div class="loading-overlay" id="loadingOverlay">
    <div class="spinner"></div>
  </div>

  <!-- Side Navigation -->
  <div id="mySidenav" class="sidenav">
    <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
    <div class="profile-section">
      <?php
        if (isset($_SESSION['login_user'])) {
          echo "<img class='img-circle profile_img' height=120 width=120 src='images/".$_SESSION['pic']."'><br><br>";
          echo "<div style='font-size: 18px; margin-top: 15px;'>Welcome<br><strong>".$_SESSION['login_user']."</strong></div>";
        }
      ?>
    </div>
    <div class="h"><a href="events.php"><i class="fas fa-calendar-alt"></i> Events</a></div>
    <div class="h"><a href="joined_events.php"><i class="fas fa-users"></i> Joined Events</a></div>
  </div>

  <div id="main">
    <button class="menu-btn" onclick="openNav()">
      <i class="fas fa-bars"></i> Menu
    </button>

    <script>
      function openNav() {
        document.getElementById("mySidenav").style.width = "300px";
        document.getElementById("main").style.marginLeft = "300px";
        document.body.style.backgroundColor = "rgba(0,0,0,0.4)";
      }

      function closeNav() {
        document.getElementById("mySidenav").style.width = "0";
        document.getElementById("main").style.marginLeft = "0";
        document.body.style.backgroundColor = "";
      }
      
      // Add loading animation to form submissions
      document.addEventListener('DOMContentLoaded', function() {
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
          form.addEventListener('submit', function() {
            document.getElementById('loadingOverlay').style.display = 'flex';
          });
        });
      });
    </script>

    <h2 class="page-title">Events Dashboard</h2>

    <!-- Action Forms -->
    <div class="action-forms">
      <!-- Search Form -->
      <div class="form-container">
        <form class="navbar-form" method="post">
          <i class="fas fa-search" style="color: #3498db; margin-right: 10px;"></i>
          <input class="form-control" type="text" name="search" placeholder="Search events..." required="">
          <button type="submit" name="submit" class="btn-action">
            <i class="fas fa-search"></i> Search
          </button>
        </form>
      </div>

      <!-- Join Event Form -->
      <div class="form-container">
        <form class="navbar-form" method="post">
          <i class="fas fa-plus-circle" style="color: #1abc9c; margin-right: 10px;"></i>
          <input class="form-control" type="text" name="event_id" placeholder="Enter Event ID" required="">
          <button type="submit" name="submit1" class="btn-action">
            <i class="fas fa-user-plus"></i> Join Event
          </button>
        </form>
      </div>
    </div>

    <?php
      if (isset($_POST['submit'])) {
        $q = pg_query($db, "SELECT * FROM event_name WHERE event_name ILIKE '%$_POST[search]%'");

        if (pg_num_rows($q) == 0) {
          echo "<div class='no-results'>
                  <i class='fas fa-search' style='font-size: 3em; color: #bdc3c7; margin-bottom: 20px;'></i><br>
                  Sorry! No Event found. Try searching again.
                </div>";
        } else {
          echo "<div class='events-table'>";
          echo "<table class='table table-bordered table-hover'>";
          echo "<tr>
                  <th><i class='fas fa-hashtag'></i> Event ID</th>
                  <th><i class='fas fa-calendar'></i> Event Name</th>
                  <th><i class='fas fa-map-marker-alt'></i> Location</th>
                  <th><i class='fas fa-clock'></i> Date</th>
                  <th><i class='fas fa-info-circle'></i> Description</th>
                </tr>";
          while ($row = pg_fetch_assoc($q)) {
            echo "<tr>
                    <td>{$row['event_id']}</td>
                    <td><strong>{$row['event_name']}</strong></td>
                    <td>{$row['location']}</td>
                    <td>{$row['event_date']}</td>
                    <td>{$row['description']}</td>
                  </tr>";
          }
          echo "</table>";
          echo "</div>";
        }
      } else {
        $res = pg_query($db, "SELECT * FROM event_name ORDER BY event_id ASC");

        echo "<div class='events-table'>";
        echo "<table class='table table-bordered table-hover'>";
        echo "<tr>
                <th><i class='fas fa-hashtag'></i> Event ID</th>
                <th><i class='fas fa-calendar'></i> Event Name</th>
                <th><i class='fas fa-map-marker-alt'></i> Location</th>
                <th><i class='fas fa-clock'></i> Date</th>
                <th><i class='fas fa-info-circle'></i> Description</th>
              </tr>";
        while ($row = pg_fetch_assoc($res)) {
          echo "<tr>
                  <td>{$row['event_id']}</td>
                  <td><strong>{$row['event_name']}</strong></td>
                  <td>{$row['location']}</td>
                  <td>{$row['event_date']}</td>
                  <td>{$row['description']}</td>
                </tr>";
        }
        echo "</table>";
        echo "</div>";
      }

      if (isset($_POST['submit1'])) {
        if (isset($_SESSION['login_user'])) {
          $volunteer = $_SESSION['login_user'];
          $event_id = $_POST['event_id'];

          // Check if already joined
          $check = pg_query($db, "SELECT * FROM event_volunteer WHERE event_id = '$event_id' AND volunteer_id = '$volunteer'");
          if (pg_num_rows($check) > 0) {
            echo "<div class='status-message status-error'>
                    <i class='fas fa-exclamation-triangle'></i> Already joined this event.
                  </div>";
          } else {
            // Fetch event details
            $event_query = pg_query($db, "SELECT * FROM event_name WHERE event_id = '$event_id'");
            if ($event_data = pg_fetch_assoc($event_query)) {
              $name = pg_escape_string($event_data['event_name']);
              $loc = pg_escape_string($event_data['location']);
              $date = $event_data['event_date'];
              $desc = pg_escape_string($event_data['description']);

              pg_query($db, "INSERT INTO event_volunteer (event_id, event_name, location, event_date, description, volunteer_id)
                VALUES ('$event_id', '$name', '$loc', '$date', '$desc', '$volunteer')");
              echo "<div class='status-message status-success'>
                      <i class='fas fa-check-circle'></i> You have successfully joined the event.
                    </div>";
            } else {
              echo "<div class='status-message status-error'>
                      <i class='fas fa-times-circle'></i> Invalid Event ID.
                    </div>";
            }
          }
        } else {
          echo "<script>alert('You must login to join an event');</script>";
        }
      }
    ?>
  </div>
</body>
</html>