<!DOCTYPE html>
<html lang="en">
<head>
  <title>Parking Status</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Add Bootstrap Icons library -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
  <style>
    body {
      background-color: #0047ab;
    }

    .container {
      max-width: 600px;
      margin: 0 auto;
      padding: 30px;
      position: relative;
    }

    .card {
      background-color: white;
      border-radius: 10px;
      padding: 30px;
      box-shadow: 0px 0px 15px 0px rgba(0,0,0,0.1);
      position: relative; /* Add position relative to make icon absolute positioned relative to this container */
    }

    .btn-custom {
      background-color: blue;
      border-radius: 4px;
      color: white;
      padding: 15px 0;
      text-align: center;
      text-decoration: none;
      display: block;
      font-size: 16px;
      margin-top: 20px;
      width: 100%;
    }

    .btn-custom:hover {
      background-color: darkblue;
    }

    .parking-info {
      text-align: center;
    }

    .emergency-icon {
      position: absolute;
      top: 10px;
      right: 10px;
      cursor: pointer;
      color: red;
      font-size: 24px;
    }
  </style>
</head>
<body>

<?php
  $pnumber = $_GET['pnumber'];
  include 'dbconn.php';
  $sql = "SELECT * FROM precord INNER JOIN pslot ON precord.s_ID = pslot.s_ID WHERE plate_no = '$pnumber'";
  $result = $conn->query($sql);
  
  if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
      $rid = $row["r_ID"];
      $plate = $row["plate_no"];
      $loc = $row["s_no"];
      $in = $row["time_in"];
      $fare = $row["price"];
    }
  } else {
    echo "";
  }

  $conn->close();
?>  

<div class="container">
  <div class="card">
    <!-- Icon moved inside the card -->
    <div class="emergency-icon" onclick="showEmergencyNumber()">
      <i class="bi bi-telephone-fill"></i>
    </div>
    <div class="parking-info">
      <img src="../sm.png" alt="Parking Logo" width="100" height="100">
      <h1>Parking Status</h1>
      <h5>Please park in to the designated (Park Location)</h5>
      <hr>
      <h3>Plate Number: <?php echo $plate; ?></h3>
      <h3>Park Location: <?php echo $loc; ?></h3>
      <h3>Time IN: <?php echo $in; ?></h3>
      <h3>Fare: <?php echo $fare; ?></h3>
    </div>
    <a href="login.php" class="btn-custom">LOGOUT</a>
    <a href="#" onclick="confirmOut('<?php echo $rid;?>', '<?php echo $pnumber;?>')" class="btn-custom">OUT</a>
  </div>
</div>

<script>
  function showEmergencyNumber() {
    Swal.fire({
      title: 'Emergency Contact',
      text: 'Emergency Number: 911',
      icon: 'info',
      confirmButtonText: 'Close'
    });
  }

  function confirmOut(rid, pnumber) {
    Swal.fire({
      title: 'Confirm',
      text: 'Are you sure you want to get out of the parking?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, get out!'
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire(
          'Notified!',
          'Getting out in parking notified, please go to the exit.',
          'success'
        ).then(() => {
          window.location.href = 'expire.php?id=' + rid + '&pnum=' + pnumber;
        });
      }
    });
  }
</script>

</body>
</html>
