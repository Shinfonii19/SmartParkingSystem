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
  <!-- SweetAlert CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.min.css">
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

    /* Action icons */
    .action-icons .fa-check {
      color: green;
      margin-right: 10px;
      cursor: pointer;
    }

    .action-icons .fa-times {
      color: red;
      cursor: pointer;
    }
    .h1 {
      text-align: center;
    }
    .dropdown-item {
    color: #ffffff; /* Text color */
  }

  .dropdown-item:hover {
    background-color: #0A3066 !important; /* Hover background color */
  }

  .dropdown-menu {
    background-color: #1B4DFF; /* Dropdown background color */
    border: none; /* Remove border */
    
  }

  .dropdown-menu a:hover {
    background-color: #0A3066 !important; /* Hover background color */
    color: white;
  }
  .sortable {
      cursor: pointer;
    }

    .sortable::after {
      font-family: 'Font Awesome 5 Free';
      content: '\f0dc'; /* Default icon (down arrow) */
      margin-left: 5px;
    }

    .sortable.th-sort-asc::after {
      content: '\f0de'; /* Up arrow */
    }

    .sortable.th-sort-desc::after {
      content: '\f0dd'; /* Down arrow */
    }
    th {
      Color: white;
      background-color: #1441E4;
    }
  </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-sticky">
      <div class="text-center">
        <img src="../img/sm.png" alt="Logo" style="width: 80px;">
      </div>
      <h6 class="sidebar-heading px-3 mt-3 mb-1">
        Parking Management System
      </h6>
      <div class="name text-center">
        <span style="color:white; font-weight:bold;"><?php echo $name; ?></span><br>
        <span class="employee-id">Employee ID: <?php echo $employeeID; ?></span>
      </div>
      <hr class="white-hr">
    <ul class="nav flex-column">
      <li class="nav-item">
        <a class="nav-link" href="a-pinfo.php?id=<?php echo $aydi;?>">
          <i class="fas fa-info"></i> &nbspParking Information
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="parkreport.php?id=<?php echo $aydi;?>">
          <i class="fas fa-car"></i> Parking Reports
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="collection.php?id=<?php echo $aydi;?>">
          <i class="fas fa-dollar-sign"></i> Collection Reports
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="userlogs.php?id=<?php echo $aydi;?>">
          <i class="fas fa-clock"></i> Logs Reports
        </a>
      </li>
      <li class="nav-item dropdown" id="navbarDropdown">
        <a class="nav-link" href="#">
          <i class="fas fa-users"></i> &nbspUsers
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="active.php?id=<?php echo $aydi;?>">Active</a>
          <a class="dropdown-item" href="deactive.php?id=<?php echo $aydi;?>">Deactive</a>
          <a class="dropdown-item" href="pending.php?id=<?php echo $aydi;?>">Pending</a>
        </div>
      </li>
    </ul>
    <div class="logout">
      <a href="logout.php?id=<?php echo $aydi;?>"><i class="fas fa-sign-out-alt"></i> &nbspLogout</a>
    </div>
  </div>
</div>

<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2  border-bottom">
    <!-- Your main content here -->
    <h1 class="h2">Pending Users</h1>
  </div>

  <!-- User Table -->
  <div class="form-container">
    <table class="table table-striped w-100">
      <thead>
        <tr>
          <th scope="col">User ID</th>
          <th scope="col">Employee ID</th>
          <th scope="col">Name</th>
          <th scope="col">Role</th>
          <th scope="col" class="sortable" data-sort="created">Created</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
          require 'pending_queries.php'
        ?>
      </tbody>
    </table>
  </div>
</main>

<!-- Bootstrap JS and dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<!-- SweetAlert JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
  // Add jQuery script to handle hover event for dropdown
  $(document).ready(function(){
    // On hover, show dropdown menu
    $('#navbarDropdown').hover(function(){
      $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeIn(500);
    }, function(){
      $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeOut(500);
    });
  });
</script>
<script>
  $(document).ready(function(){
    // Function to handle sorting of the "Created" column
    $('.sortable').on('click', function() {
      var table = $(this).closest('table');
      var rows = table.find('tbody > tr').get();
      var index = $(this).index();
      var order = $(this).hasClass('th-sort-asc') ? -1 : 1;

      rows.sort(function(a, b) {
        var aValue = $(a).find('td').eq(index).text();
        var bValue = $(b).find('td').eq(index).text();
        
        // Convert date strings to Date objects for proper comparison
        var aDate = new Date(aValue);
        var bDate = new Date(bValue);

        // Compare dates based on the sorting order
        if (aDate < bDate) return order;
        if (aDate > bDate) return -order;
        return 0;
      });

      // Toggle sorting order class and icon
      $(this).toggleClass('th-sort-asc th-sort-desc');

      // Reorder table rows
      $.each(rows, function(index, row) {
        table.children('tbody').append(row);
      });
    });
  });
</script>
<script>
  function approveUser(userId) {
    Swal.fire({
      title: 'Are you sure?',
      text: `Do you want to approve the user with ID ${userId}?`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, approve it!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: 'approve_user.php',
          type: 'POST',
          data: { userId: userId },
          success: function(response) {
            console.log('AJAX response:', response); // Debugging line
            if (response.trim() === 'success') { // Ensure to trim response for whitespace
              Swal.fire(
                'Approved!',
                `User with ID ${userId} has been approved.`,
                'success'
              ).then(() => {
                location.reload(); // Reload the page to update the table
              });
            } else {
              Swal.fire(
                'Error!',
                `There was a problem approving the user: ${response}`,
                'error'
              );
            }
          },
          error: function(xhr, status, error) {
            console.error('AJAX error:', status, error); // Debugging line
            Swal.fire(
              'Error!',
              'There was a problem with the server. Please try again later.',
              'error'
            );
          }
        });
      }
    });
  }
</script>
<script>
  function rejectUser(userId) {
    Swal.fire({
      title: 'Are you sure?',
      text: `Do you want to reject the user with ID ${userId}?`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, reject it!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: 'reject_user.php', // Create this PHP file to handle the approval process
          type: 'POST',
          data: { userId: userId },
          success: function(response) {
            // Check if the response is successful
            if (response === 'success') {
              Swal.fire(
                'Rejected!',
                `User with ID ${userId} has been rejected.`,
                'success'
              ).then(() => {
                location.reload(); // Reload the page to update the table
              });
            } else {
              Swal.fire(
                'Error!',
                'There was a problem rejecting the user.',
                'error'
              );
            }
          },
          error: function() {
            Swal.fire(
              'Error!',
              'There was a problem with the server. Please try again later.',
              'error'
            );
          }
        });
      }
    });
  }
</script>
</body>
</html>
