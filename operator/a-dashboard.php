<?php
include "dbconn.php";
$aydi = $_GET["id"];

// Assuming $conn is your database connection variable

// Query to get user's name and employee ID based on the provided ID
$query = "SELECT user_name, user_EID FROM usertb WHERE user_ID = $aydi";
$result = mysqli_query($conn, $query);

// Fetch user's name and employee ID from the result
if ($row = mysqli_fetch_assoc($result)) {
    $name = $row['user_name'];
    $employeeID = $row['user_EID'];
} else {
    // Handle error if no user found with the provided ID
    $name = "Unknown";
    $employeeID = "Unknown";
}

// Assuming $dbConnection is your database connection variable

// Query to get counts of records with different statuses
$query = "SELECT 
            SUM(CASE WHEN s_status = 'Available' THEN 1 ELSE 0 END) AS available_count,
            SUM(CASE WHEN s_status = 'Unavailable' THEN 1 ELSE 0 END) AS unavailable_count,
            SUM(CASE WHEN s_status = 'Occupied' THEN 1 ELSE 0 END) AS occupied_count
          FROM pslot";
$result = mysqli_query($conn, $query);

// Fetch counts from the result
if ($row = mysqli_fetch_assoc($result)) {
    $availableCount = $row['available_count'];
    $unavailableCount = $row['unavailable_count'];
    $occupiedCount = $row['occupied_count'];
} else {
    // Handle error if no records found
    $availableCount = 0;
    $unavailableCount = 0;
    $occupiedCount = 0;
}
?>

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
      background-color: #1B4DFF; /* Changed background color */
      width: 250px;
    }

    .sidebar-sticky {
      position: relative;
      top: 0;
      height: calc(100vh - 48px);
      padding-top: 0.5rem;
      overflow-x: hidden;
      overflow-y: auto; /* Scrollable contents if viewport is shorter than content. */
    }

    .sidebar-heading {
      font-size: 1.1rem;
      font-weight: bold;
      text-transform: uppercase;
      border-bottom: 1px solid white; /* Changed line color */
      padding-bottom: 0.5rem;
      margin-bottom: 1rem;
      color: white; /* Changed text color */
      text-align: center; /* Center alignment */
    }

    .name {
      margin-top: 10px;
      font-size: 1.1rem;
      font-weight: bold;
      color: white; /* Changed text color */
      text-align: center; /* Center alignment */
    }

    .employee-id {
      font-size: 0.9rem;
      color: white; /* Changed text color */
      font-weight: bold;
    }

    .nav-link {
      font-size: 1.1rem; /* Increased font size */
      color: white; /* Changed text color */
      font-family: 'Helvetica', sans-serif; /* Changed font family */
      margin-bottom: 10px; /* Added margin bottom */
    }

    .nav-link .fa {
      margin-right: 10px;
      color: white; /* Changed icon color */
    }

    .nav-link:hover {
      background-color: #0A3066; /* Darker background color on hover */
      color: white; /* Change text color to white on hover */
    }

    .logout {
      position: absolute;
      bottom: 20px;
      left: 0;
      width: 100%;
      text-align: center;
    }

    .logout a {
      color: white; /* Changed logout link color to white */
      font-weight: bold;
    }

    .logout a:hover {
      color: #dc3545; /* Change logout link color to red on hover */
    }

    /* Change color of hr */
    .white-hr {
      border-top: 1px solid white;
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
  <span style="color:white; font-weight:bold;"><?php echo $name; ?></span><br>
  <span class="employee-id">Employee ID: <?php echo $employeeID; ?></span>
  </div>
    <hr class="white-hr"> <!-- Add white-hr class to change color -->
    <ul class="nav flex-column">
      <li class="nav-item">
        <a class="nav-link" href="a-dashboard.php?id=<?php echo $aydi;?>">
          <i class="fas fa-chart-bar"></i> Dashboard
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="a-precord.php?id=<?php echo $aydi;?>">
          <i class="fas fa-file-alt"></i> Parking Records
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="transaction.php?id=<?php echo $aydi;?>">
          <i class="fas fa-car"></i> Parking Transaction
        </a>
      </li>
    </ul>
    <div class="logout">
      <a href="logout.php?aydi=<?php echo $aydi;?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
  </div>
</div>

<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <!-- Your main content here -->
    <h1 class="h2">Dashboard</h1>
  </div>
  <div class="row">
    <div class="col-md-4">
      <div class="card text-white bg-success mb-3">
        <div class="card-header">Available</div>
        <div class="card-body">
          <h5 class="card-title"><?php echo $availableCount; ?></h5>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-white bg-danger mb-3">
        <div class="card-header">Unavailable</div>
        <div class="card-body">
          <h5 class="card-title"><?php echo $unavailableCount; ?></h5>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-white bg-info mb-3">
        <div class="card-header">Occupied</div>
        <div class="card-body">
          <h5 class="card-title"><?php echo $occupiedCount; ?></h5>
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

