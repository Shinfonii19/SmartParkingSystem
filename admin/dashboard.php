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
      <img src="img/sm.png" alt="Logo" style="width: 80px;">
    </div>
    <h6 class="sidebar-heading px-3 mt-3 mb-1">
      Parking Management System
    </h6>
    <div class="name text-center">
      <span style="color:white; font-weight:bold;">Ron Jerald Capiral</span><br>
      <span class="employee-id">Employee ID: 12345</span>
    </div>
    <hr class="white-hr"> <!-- Add white-hr class to change color -->
    <ul class="nav flex-column">
      <li class="nav-item">
        <a class="nav-link" href="#">
          <i class="fas fa-file-alt"></i> Parking Information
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
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <!-- Your main content here -->
    <h1 class="h2">Main Content</h1>
  </div>
</main>

<!-- Bootstrap JS and dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
