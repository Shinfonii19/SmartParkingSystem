<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Parking Management System</title>
  <!-- Bootstrap CSS -->
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <!-- Custom styles for sidebar -->
  <style>
    body {
      background-color: #ECF6FF;
    }
    /* Sidebar */
    .sidebar {
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
      z-index: 100;
      padding: 16px 0 0;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      background-color: #1B4DFF;
      width: 250px;
    }
    .sidebar-sticky {
      position: relative;
      top: 0;
      height: calc(100vh - 48px);
      padding-top: 0.5rem;
      overflow-x: hidden;
      overflow-y: auto;
    }
    .sidebar-heading {
      font-size: 1.1rem;
      font-weight: bold;
      text-transform: uppercase;
      border-bottom: 1px solid white;
      padding-bottom: 0.5rem;
      margin-bottom: 1rem;
      color: white;
      text-align: center;
    }
    .name {
      margin-top: 10px;
      font-size: 1.1rem;
      font-weight: bold;
      color: white;
      text-align: center;
    }
    .employee-id {
      font-size: 0.9rem;
      color: white;
      font-weight: bold;
    }
    .nav-link {
      font-size: 1.1rem;
      color: white;
      font-family: 'Helvetica', sans-serif;
      margin-bottom: 10px;
    }
    .nav-link .fa {
      margin-right: 10px;
      color: white;
    }
    .nav-link:hover {
      background-color: #0A3066;
      color: white;
    }
    .logout {
      position: absolute;
      bottom: 20px;
      left: 0;
      width: 100%;
      text-align: center;
    }
    .logout a {
      color: white;
      font-weight: bold;
    }
    .logout a:hover {
      color: #dc3545;
    }
    .white-hr {
      border-top: 1px solid white;
    }
    /* Custom styles for main content containers */
    .container-left {
      background-color: azure;
      padding: 20px;
      margin-bottom: 10px;
      height: 40%;
      overflow-y: auto;
    }
    .container-left table thead {
      background-color: #1B4DFF; /* Blue background color */
      color: white;
    }
    .container-right {
      background-color: azure;
      padding: 20px;
      height: 80%;
    }
    .container-secondary-left {
      background-color: azure;
      padding: 20px;
      height: 40%;
      overflow-y: auto;
    }
    .container-secondary-left table thead {
      background-color: #1B4DFF; /* Blue background color */
      color: white;
    }
    .receipt{
      border-radius: 10px;
    }
    .receipt-content{
      margin-left:10px;
      padding:10px;
    }
    .receipt-head{
      text-align:center;
    }
    /* Ensure padding at the bottom of the main content */
    main {
      height: calc(100vh - 20px);
      padding-bottom: 40px; /* Added extra bottom padding */
    }
  </style>
</head>
<body>

<div class="sidebar">
  <div class="sidebar-sticky">
    <div class="text-center">
      <img src="sm.png" alt="Logo" style="width: 80px;">
    </div>
    <h6 class="sidebar-heading px-3 mt-3 mb-1">
      Parking Management System
    </h6>
    <div class="name text-center">
      <span style="color:white; font-weight:bold;">Ron Jerald Capiral</span><br>
      <span class="employee-id">Employee ID: 12345</span>
    </div>
    <hr class="white-hr">
    <ul class="nav flex-column">
      <li class="nav-item">
        <a class="nav-link active" href="#">
          <i class="fas fa-user"></i> Profile
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#">
          <i class="fas fa-chart-bar"></i> Dashboard
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#">
          <i class="fas fa-file-alt"></i> Parking Records
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#">
          <i class="fas fa-car"></i> Parking Transaction
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="collection.php">
          <i class="fas fa-file-pdf"></i> Generate Reports
        </a>
      </li>
    </ul>
    <div class="logout">
      <a href="#"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
 </div>
</div>

<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
  <divclass="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Main Content</h1>
  </div>

  <div class="container-fluid h-100">
    <div class="row h-100">
      <div class="col-md-6 d-flex flex-column h-100">
        <div class="container-left flex-fill">
          <h2>Container 1</h2>
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Slot Number</th>
                <th>Plate Number</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php
                 include "dbconn.php";

                  
                $sql = "SELECT r_ID, s_no, s_block, s_floor, plate_no, date, status
                        FROM precord
                        LEFT JOIN pslot
                        ON precord.s_ID = pslot.s_ID WHERE del_stat = '1' AND status = 'IN';";

                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["s_no"] . "</td>";
                        echo "<td>" . $row["plate_no"] . "</td>";
                        echo "<td>" . $row["date"] . "</td>";
                        echo "<td>" . $row["status"] . "</td>";
                        echo "<td> <a href='a-transact-select.php?id=" . $row["r_ID"] . "'><img src='touchscreen.png' alt='Action'></a> </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No data found</td></tr>";
                }
              ?>
            </tbody>
          </table>
        </div>
        <div class="container-secondary-left flex-fill">
          <h2>Container 2</h2>
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Slot Number</th>
                <th>Plate Number</th>
                <th>Time In</th>
                <th>Status</th>
                <th>Price</th>
              </tr>
            </thead>
            <tbody>
                  <?php
 include "dbconn.php";

 $id=$_GET['id'];



$sql = "SELECT r_ID, s_no, plate_no, time_in, status, price
FROM precord
LEFT JOIN pslot
ON precord.s_ID = pslot.s_ID WHERE del_stat = '1' AND r_ID = $id; ";

$result = $conn->query($sql);


    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["s_no"] . "</td>";
            echo "<td>" . $row["plate_no"] . "</td>";
            echo "<td>" . $row["time_in"] . "</td>";
            echo "<td>" . $row["status"] . "</td>";
             echo "<td>" . $row["price"] . "</td>";
           
            
            
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='3'>No data found</td></tr>";
    }


    ?>
             
            </tbody>
          </table>
                
            <form action="transac-addpay.php" method="POST">
               <input type="text" name="pay" placeholder="Payment..." class="form-control">
               <input type="hidden" name="id" value="<?php echo $id; ?>">
               <button type="submit">Enter</button>
               </form>

        </div>
      </div>
      <div class="col-md-6 d-flex flex-column h-100">
        <div class="container-right flex-fill">


          <h2>Container 3</h2>

 <?php
               
     include "dbconn.php";
                  $sql1= "Select * FROM transac WHERE r_ID = '$id'";
                  $result = $conn->query($sql1);

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            
                  $transid= $row['trans_ID'];      
        }
    } else {
        echo "<tr><td colspan='3'>No data found</td></tr>";
    }
 ?>
               <?php
               
               include "dbconn.php";
                  $sql1= "Select precord.r_ID, user_name, s_no, plate_no, trans_ID, time_in, price, payment 
                        FROM transac 
                        JOIN usertb ON transac.user_ID = usertb.user_ID 
                        JOIN precord on transac.r_ID = precord.r_ID 
                        JOIN pslot ON precord.s_ID = pslot.s_ID 
                        WHERE del_stat = '1' AND trans_ID = '$transid' ";

                        $result = $conn->query($sql1);


    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            
                  $opename= $row['user_name'];
                  $snumber= $row['s_no'];
                  $plateno= $row['plate_no'];
                  $ticketno= $row['trans_ID'];
                  $timein= $row['time_in'];
                  $price= $row['price'];
                  $payment= $row['payment'];

                 
        }
    } else {
        echo "<tr><td colspan='3'>No data found</td></tr>";
    }
                 $change= $payment - $price;
               ?>

          <div class="receipt">
            <div class="receipt-head">
              <h2>Sm City Valenzuela</h2>
              <p>MC- Arthur Karuhatan NCR.</p>
              <p>THIRD DISTRICT</p>
              <p>CITY OF VALENZUELA</p>
              <p>Ticket Number: <?php echo $ticketno; ?>  </p>
              <p>Plate Number: <?php echo $plateno; ?> </p>
              <h2>Car</h2>
            </div>
            <div class="receipt-content">
              <p>Cashier: <?php echo $opename; ?></p>
              <p>Location:<?php echo $snumber; ?> </p>
              <p>Date In: <?php echo $timein; ?></p>
              <p>===============================</p>
              <p>Amount Due: <?php echo $price; ?></p>
              <p>Payment: <?php echo $payment; ?></p>
              <p>Change:<?php echo $change; ?> </p>
              <p>===============================</p>
            </div>
            <h3>Thank you and Drive Safe!</h3>
          </div>
        </div>
      </div>
    </div>
  </div>
  
</main>

<!-- Bootstrap JS and dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

