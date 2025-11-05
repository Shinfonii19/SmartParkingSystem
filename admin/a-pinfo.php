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
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <!-- Custom styles for sidebar -->
  <style>
    body {
      background-color: #ECF6FF;
    }
    th{
        background-color: #1B4DFF;
        color: white;
    }
    .table {
      text-align: center;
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
    .dropdown-item {
      color: #ffffff;
    }
    .dropdown-item:hover {
      background-color: #0A3066 !important;
    }
    .dropdown-menu {
      background-color: #1B4DFF;
      border: none;
    }
    .dropdown-menu a:hover {
      background-color: #0A3066 !important;
      color: white;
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
        <a class="nav-link" href="a-pinfo.php?id=<?php echo $aydi; ?>">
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
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
      <h1 class="h2">Parking Slots</h1>
    </div>
    <div class="mb-3">
      <input type="text" id="searchInput" class="form-control" placeholder="Search">
    </div>
    <button class="btn btn-primary mb-3" id="addInfoButton">Add Info</button>
    <div class="table-responsive">
      <table class="table table-striped table-bordered">
        <thead>
          <tr>
            <th>Slot Number</th>
            <th>Block</th>
            <th>Location</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="tableBody">
          <?php
            include "dbconn.php";
            $sql = "SELECT * FROM pslot";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
              while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['s_no'] . "</td>";
                echo "<td>" . $row['s_block'] . "</td>";
                echo "<td>" . $row['s_floor'] . "</td>";
                echo "<td>" . $row['s_status'] . "</td>";
                echo "<td><a href='#' class='editButton' data-id='" . $row["s_ID"] . "'><img src='editlogo.png' alt='Edit'></a></td>";
                echo "</tr>";
              }
            } else {
              echo "<tr><td colspan='5'>No records found</td></tr>";
            }
            $conn->close();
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
  $(document).ready(function(){
    // On hover, show dropdown menu
    $('#navbarDropdown').hover(function(){
      $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeIn(500);
    }, function(){
      $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeOut(500);
    });
  });

  // JavaScript code for submitting form when month is changed
  document.getElementById('month-year').addEventListener('change', function() {
    document.getElementById('reportForm').submit();
  });

</script>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
      let filter = this.value.toLowerCase();
      let rows = document.querySelectorAll('#tableBody tr');
      rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
      });
    });

    document.getElementById('addInfoButton').addEventListener('click', function() {
      Swal.fire({
        title: 'Add Parking Slot Info',
        html:
          '<input id="slotNumber" class="swal2-input" placeholder="Slot Number"><br><br>' +
          '<select id="block" class="swal2-input">' +
          '<option value="">Select Block</option>' +
          '<option value="A">A</option>' +
          '<option value="B">B</option>' +
          '<option value="C">C</option>' +
          '<option value="D">D</option>' +
          '<option value="E">E</option>' +
          '<option value="F">F</option>' +
          '</select><br><br>' +
          '<select id="location" class="swal2-input">' +
          '<option value="">Select Location</option>' +
          '<option value="1st Floor">1st Floor</option>' +
          '<option value="2nd Floor">2nd Floor</option>' +
          '</select>',
        focusConfirm: false,
        preConfirm: () => {
          const slotNumber = document.getElementById('slotNumber').value;
          const block = document.getElementById('block').value;
          const location = document.getElementById('location').value;

          if (!slotNumber || !block || !location) {
            Swal.showValidationMessage(`Please enter all details`);
            return false;
          }

          return { slotNumber: slotNumber, block: block, location: location };
        }
      }).then((result) => {
        if (result.isConfirmed) {
          const { slotNumber, block, location } = result.value;

          fetch('add_parking_slot.php', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json'
            },
            body: JSON.stringify({ slotNumber: slotNumber, block: block, location: location })
          })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              Swal.fire('Success!', 'Parking slot added successfully.', 'success').then(() => {
                location.reload();
              });
            } else {
              Swal.fire('Error', data.message, 'error');
            }
          });
        }
      });
    });

    document.querySelectorAll('.editButton').forEach(button => {
      button.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        Swal.fire({
          title: 'Update Parking Slot Status',
          html:
            '<select id="status" class="swal2-input">' +
            '<option value="">Select Status</option>' +
            '<option value="Available">Available</option>' +
            '<option value="Unavailable">Unavailable</option>' +
            '<option value="Occupied">Occupied</option>' +
            '</select>',
          focusConfirm: false,
          preConfirm: () => {
            const status = document.getElementById('status').value;
            if (!status) {
              Swal.showValidationMessage(`Please select a status`);
              return false;
            }
            return { id: id, status: status };
          }
        }).then((result) => {
          if (result.isConfirmed) {
            const { id, status } = result.value;

            fetch('update_parking_slot.php', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json'
              },
              body: JSON.stringify({ id: id, status: status })
            })
            .then(response => response.json())
            .then(data => {
              if (data.success) {
                Swal.fire('Success!', 'Parking slot status updated successfully.', 'success').then(() => {
                  location.reload();
                });
              } else {
                Swal.fire('Error', data.message, 'error');
              }
            });
          }
        });
      });
    });
  </script>





</body>
</html>
