<?php
  include "DBconnect.php";
  include "navbaradmin.php";
?>

<!DOCTYPE html>
<html>
<head>
  <title>Events</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <style type="text/css">
    /* your CSS styles here, unchanged */
    .srch {
      padding-left: 1000px;
    }

    body {
      font-family: "Lato", sans-serif;
      transition: background-color .5s;
    }

    .sidenav {
      height: 100%;
      margin-top: 50px;
      width: 0;
      position: fixed;
      z-index: 1;
      top: 0;
      left: 0;
      background-color: #222;
      overflow-x: hidden;
      transition: 0.5s;
      padding-top: 60px;
    }

    .sidenav a {
      padding: 8px 8px 8px 32px;
      text-decoration: none;
      font-size: 25px;
      color: #818181;
      display: block;
      transition: 0.3s;
    }

    .sidenav a:hover {
      color: white;
    }

    .sidenav .closebtn {
      position: absolute;
      top: 0;
      right: 25px;
      font-size: 36px;
      margin-left: 50px;
    }

    #main {
      transition: margin-left .5s;
      padding: 16px;
    }

    @media screen and (max-height: 450px) {
      .sidenav {padding-top: 15px;}
      .sidenav a {font-size: 18px;}
    }

    .img-circle {
      margin-left: 20px;
    }

    .h:hover {
      color:white;
      width: 300px;
      height: 50px;
      background-color: #00544c;
    }
  </style>

</head>
<body>

<div id="mySidenav" class="sidenav">
  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>

  <div style="color: white; margin-left: 60px; font-size: 20px;">
    <?php
      if (isset($_SESSION['login_user'])) {
        echo "<img class='img-circle profile_img' height='120' width='120' src='images/" . htmlspecialchars($_SESSION['pic']) . "'>";
        echo "<br><br>";
        echo "Welcome " . htmlspecialchars($_SESSION['login_user']);
      }
    ?>
  </div><br><br>

  <!-- Add your sidebar links here -->
  <!--<div class="h"><a href="events.php">Events</a></div>-->
</div>

<div id="main">

  <span style="font-size:30px;cursor:pointer" onclick="openNav()">&#9776; open</span>

  <script>
    function openNav() {
      document.getElementById("mySidenav").style.width = "300px";
      document.getElementById("main").style.marginLeft = "300px";
      document.body.style.backgroundColor = "rgba(0,0,0,0.4)";
    }

    function closeNav() {
      document.getElementById("mySidenav").style.width = "0";
      document.getElementById("main").style.marginLeft= "0";
      document.body.style.backgroundColor = "white";
    }
  </script>

  <h2>List Of Events</h2>

  <?php
    // Query events from the table with correct column and table names (lowercase)
    $res = pg_query($db, "SELECT event_id, event_name, location, event_date, description FROM event_name ORDER BY event_id ASC;");

    if (!$res) {
      echo "<p>Error fetching events: " . pg_last_error($db) . "</p>";
    } else {
      echo "<table class='table table-bordered table-hover'>";
      echo "<thead style='background-color: #6db6b9e6;'>";
      echo "<tr>";
      echo "<th>Event ID</th>";
      echo "<th>Event Name</th>";
      echo "<th>Location</th>";
      echo "<th>Event Date</th>";
      echo "<th>Description</th>";
      echo "</tr>";
      echo "</thead>";
      echo "<tbody>";

      while ($row = pg_fetch_assoc($res)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['event_id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['event_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['location']) . "</td>";
        echo "<td>" . htmlspecialchars($row['event_date']) . "</td>";
        echo "<td>" . htmlspecialchars($row['description']) . "</td>";
        echo "</tr>";
      }

      echo "</tbody>";
      echo "</table>";
    }
  ?>

</div>
</body>
</html>
