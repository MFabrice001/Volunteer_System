<?php
include "DBConnect.php";
include "navbarcompany.php";
?>

<!DOCTYPE html>
<html>
<head>
  <title>Modify Event</title>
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
      <h1 style="text-align: center; font-size: 25px;">Modify Event</h1>

      <form name="Registration" action="" method="post">
        <div class="login">
          <input class="form-control" type="number" name="event_id" placeholder="Event ID" required> <br>
          <input class="form-control" type="text" name="event_name" placeholder="Event Name" required> <br>
          <input class="form-control" type="text" name="location" placeholder="Location" required> <br>
          <input class="form-control" type="date" name="event_date" placeholder="Event Date" required> <br>
          <input class="form-control" type="text" name="description" placeholder="Description" required> <br>

          <input class="btn btn-default" type="submit" name="submit" value="Update" style="color: black; width: 70px; height: 30px"> 
        </div>
      </form>
    </div>
  </div>
</section>

<?php
if (isset($_POST['submit'])) {
    $event_id = pg_escape_string($db, $_POST['event_id']);
    $event_name = pg_escape_string($db, $_POST['event_name']);
    $location = pg_escape_string($db, $_POST['location']);
    $event_date = pg_escape_string($db, $_POST['event_date']);
    $description = pg_escape_string($db, $_POST['description']);

    $update_query = "
        UPDATE event_name
        SET event_name = '$event_name',
            location = '$location',
            event_date = '$event_date',
            description = '$description'
        WHERE event_id = $event_id
    ";

    $result = pg_query($db, $update_query);

    if ($result) {
        echo "<script>alert('Update successful');</script>";
    } else {
        echo "<script>alert('Update failed');</script>";
    }
}
?>

</body>
</html>
