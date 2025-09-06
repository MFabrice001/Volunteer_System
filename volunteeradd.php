<?php
  include "DBConnect.php";
  include "navbaradmin.php";
?>

<!DOCTYPE html>
<html>
<head>
  <title>Volunteer Registration to Event</title>
  <link rel="stylesheet" type="text/css" href="style.css">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> 

  <style type="text/css">
    section {
      margin-top: -20px;
    }
  </style>   
</head>
<body>

<section>
  <div class="reg_img">
    <div class="box2">
        <h1 style="text-align: center; font-size: 35px;font-family: Lucida Console;">Volunteer Management System</h1>
        <h1 style="text-align: center; font-size: 25px;">Add Volunteer to Event</h1>

      <form name="Registration" action="" method="post">
        <div class="login">
          <input class="form-control" type="text" name="event_id" placeholder="Event ID" required> <br>
          <input class="form-control" type="text" name="event_name" placeholder="Event Name" required> <br>
          <input class="form-control" type="text" name="location" placeholder="Location" required> <br>
          <input class="form-control" type="text" name="volunteer_id" placeholder="Volunteer ID" required><br>
          <input class="btn btn-default" type="submit" name="submit" value="Add" style="color: black; width: 70px; height: 30px">
        </div>
      </form>
    </div>
  </div>
</section>

<?php
if (isset($_POST['submit'])) {
    $event_id = $_POST['event_id'];
    $event_name = $_POST['event_name'];
    $location = $_POST['location'];
    $volunteer_id = $_POST['volunteer_id'];

    // Check if volunteer already registered for this event
    $check_sql = "SELECT * FROM event_volunteer WHERE event_id = $1 AND volunteer_id = $2";
    $check_result = pg_query_params($db, $check_sql, array($event_id, $volunteer_id));

    if (pg_num_rows($check_result) > 0) {
        echo "<script>alert('Volunteer already registered for this event.');</script>";
    } else {
        // Get event_date and description from event_name table
        $event_info_sql = "SELECT event_date, description FROM event_name WHERE event_id = $1";
        $event_info_result = pg_query_params($db, $event_info_sql, array($event_id));

        if ($event_info_result && pg_num_rows($event_info_result) > 0) {
            $event_info = pg_fetch_assoc($event_info_result);
            $event_date = $event_info['event_date'];
            $description = $event_info['description'];

            // Insert into event_volunteer table
            $insert_sql = "INSERT INTO event_volunteer (event_id, event_name, location, event_date, description, volunteer_id) 
                           VALUES ($1, $2, $3, $4, $5, $6)";
            $insert_result = pg_query_params($db, $insert_sql, array($event_id, $event_name, $location, $event_date, $description, $volunteer_id));

            if ($insert_result) {
                echo "<script>alert('Volunteer successfully added to event.');</script>";
            } else {
                echo "<script>alert('Error adding volunteer.');</script>";
            }
        } else {
            echo "<script>alert('Event not found. Please check Event ID.');</script>";
        }
    }
}
?>

</body>
</html>
