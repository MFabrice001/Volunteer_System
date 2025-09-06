<?php
include "DBConnect.php";
include "navbarcompany.php";
?>

<!DOCTYPE html>
<html>
<head>
  <title>Volunteer Registration</title>
  <link rel="stylesheet" type="text/css" href="style.css">
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" />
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
      <h1 style="text-align: center; font-size: 35px; font-family: Lucida Console;">Volunteer Management System</h1>
      <h1 style="text-align: center; font-size: 25px;">Adding Volunteer to Event</h1>

      <form name="Registration" action="" method="post">
        <div class="login">
          <input class="form-control" type="number" name="event_id" placeholder="Event ID" required><br>
          <input class="form-control" type="text" name="volunteer_id" placeholder="Volunteer ID" required><br>

          <input class="btn btn-default" type="submit" name="submit" value="Add" style="color: black; width: 70px; height: 30px">
        </div>
      </form>
    </div>
  </div>
</section>

<?php
if (isset($_POST['submit'])) {
    $event_id = (int)$_POST['event_id'];
    $volunteer_id = trim($_POST['volunteer_id']);

    // Check if event exists
    $event_res = pg_query_params($db, "SELECT * FROM event_name WHERE event_id = $1", array($event_id));
    if (pg_num_rows($event_res) == 0) {
        echo '<script>alert("Event ID does not exist.");</script>';
        exit;
    }
    $event = pg_fetch_assoc($event_res);

    // Check if volunteer exists
    $vol_res = pg_query_params($db, "SELECT * FROM volunteer WHERE volunteer_id = $1", array($volunteer_id));
    if (pg_num_rows($vol_res) == 0) {
        echo '<script>alert("Volunteer ID does not exist.");</script>';
        exit;
    }

    // Check if this volunteer is already assigned to the event
    $check_res = pg_query_params($db, "SELECT * FROM event_volunteer WHERE event_id = $1", array($event_id));
    if (pg_num_rows($check_res) > 0) {
        echo '<script>alert("This event already has a volunteer assigned (due to event_id primary key constraint). Please update existing record.");</script>';
        exit;
    }

    // Insert into event_volunteer
    $insert_sql = "INSERT INTO event_volunteer (event_id, event_name, location, event_date, description, volunteer_id)
                   VALUES ($1, $2, $3, $4, $5, $6)";
    $params = array(
        $event_id,
        $event['event_name'],
        $event['location'],
        $event['event_date'],
        $event['description'],
        $volunteer_id
    );

    if (pg_query_params($db, $insert_sql, $params)) {
        echo '<script>alert("Volunteer successfully added to event.");</script>';
    } else {
        echo '<script>alert("Error adding volunteer to event.");</script>';
    }
}
?>

</body>
</html>
