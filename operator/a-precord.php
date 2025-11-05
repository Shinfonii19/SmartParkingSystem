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
// Initialize search variable
$search = "";
if (isset($_POST['search'])) {
    $search = $_POST['search'];
}

// Modify SQL query to include search functionality
$sql = "SELECT r_ID, s_no, s_block, s_floor, plate_no, date, status
        FROM precord
        LEFT JOIN pslot ON precord.s_ID = pslot.s_ID
        WHERE del_stat = '1' AND status = 'IN'";

if (!empty($search)) {
    $sql .= " AND s_no LIKE '%$search%'";
}

$result = $conn->query($sql);

// Function to handle plate number editing
function editPlateNumber($recordID, $newPlateNumber) {
    global $conn;
    $sql = "UPDATE precord SET plate_no='$newPlateNumber' WHERE r_ID=$recordID";
    if ($conn->query($sql) === TRUE) {
        echo "Record updated successfully";
    } else {
        echo "Error updating record: " . $conn->error;
    }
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
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <!-- Custom styles for sidebar -->
  <style>
    body {
      background-color: #ECF6FF;
    }
    hr {
      background-color: #1B4DFF;
    }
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
    .table thead {
      background-color: #1B4DFF;
      color: white;
    }
    .add-btn {
      background-color: #1B4DFF;
      color: #fff;
      border: none;
      padding: 6px 16px;
      border-radius: 4px;
      cursor: pointer;
      transition: background-color 0.3s;
      margin-bottom: 10px;
      margin-left: 20px;
      margin-top: 8px;
    }
    .add-btn:hover {
      background-color: #007bff;
    }
    table {
      text-align: center;
    }
  </style>
  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script>
    $(document).ready(function() {
      $('#search').on('input', function() {
        var search = $(this).val();
        $.ajax({
          url: 'search.php',
          type: 'POST',
          data: { search: search },
          success: function(data) {
            $('#table-body').html(data);
          }
        });
      });
    });
  </script>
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
    <hr class="white-hr">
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
    </ul>
    <div class="logout">
      <a href="logout.php?aydi=<?php echo $aydi;?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
  </div>
</div>

<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Main Content</h1>
  </div>

  <form method="post" class="form-inline mb-3">
    <input id="search" class="form-control mr-sm-2" type="search" name="search" placeholder="Search by Slot Number" aria-label="Search" value="<?php echo htmlspecialchars($search); ?>">
    <button class="add-btn" onclick="showAlert(event)">Add Record</button>
  </form>

  <div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th scope="col">Slot Number</th>
                <th scope="col">Block</th>
                <th scope="col">Floor</th>
                <th scope="col">Plate Number</th>
                <th scope="col">Time In</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody id="table-body">
            <?php
            // Fetch data from database and display in table
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['s_no'] . "</td>";
                    echo "<td>" . $row['s_block'] . "</td>";
                    echo "<td>" . $row['s_floor'] . "</td>";
                    echo "<td>" . $row['plate_no'] . "</td>";
                    echo "<td>" . $row['date'] . "</td>";
                    echo "<td>
                            <button class='btn btn-primary edit-btn' data-record-id='" . $row['r_ID'] . "' data-current-plate='" . $row['plate_no'] . "'>Edit</button>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='text-center'>No records found</td></tr>";
            }
            ?>
        </tbody>
    </table>
  </div>

  <!-- Include SweetAlert library -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    $(document).ready(function() {
        $('.edit-btn').click(function() {
            var recordID = $(this).data('record-id');
            var currentPlate = $(this).data('current-plate');

            Swal.fire({
                title: 'Edit Plate Number',
                input: 'text',
                inputValue: currentPlate,
                showCancelButton: true,
                confirmButtonText: 'Save',
                cancelButtonText: 'Cancel',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Plate number is required'
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    var newPlateNumber = result.value;
                    $.ajax({
                        url: 'edit_plate.php',
                        method: 'POST',
                        data: {
                            recordID: recordID,
                            newPlateNumber: newPlateNumber
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Plate Number Updated Successfully'
                            });
                            // Optionally update the table without reloading the page
                        },
                        error: function(xhr, status, error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Something went wrong!'
                            });
                        }
                    });
                }
            });
        });
    });
  </script>

  <script>
    function showAlert(event) {
        event.preventDefault(); // Prevent default form submission behavior

        Swal.fire({
            title: 'Enter your plate number',
            input: 'text',
            inputLabel: 'Plate Number',
            inputPlaceholder: 'Enter your plate number',
            showCancelButton: true,
            inputValidator: (value) => {
                if (!value) {
                    return 'You need to write something!'
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                let userInput = result.value;
                console.log(userInput); // For debugging purposes
                // Create a form and submit it
                let form = document.createElement('form');
                form.method = 'POST';
                form.action = ''; // Submits to the same page

                let inputField = document.createElement('input');
                inputField.type = 'hidden';
                inputField.name = 'input';
                inputField.value = userInput;

                form.appendChild(inputField);
                document.body.appendChild(form);
                form.submit();
            }
        });
    }
  </script>

  <?php
  // Include the database connection
  include 'dbconn.php';

  // Function to fetch the first array from the database
  function fetchDatabaseArray($conn) {
      $sql = "SELECT s_ID FROM `pslot` WHERE s_status = 'Available'";
      $result = $conn->query($sql);
      $databaseArray = [];
      if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              $databaseArray[] = $row["s_ID"];
          }
      }
      return $databaseArray;
  }

  // Function to search for the first matching value from the second array in the first array
  function searchDatabaseArray($databaseArray, $searchArray) {
      foreach ($searchArray as $value) {
          if (in_array($value, $databaseArray)) {
              return $value;
          }
      }
      return null;
  }

  // Define the second array
  $searchArray = [33, 32, 31, 30, 29, 28, 42, 41, 40, 39, 38, 37, 80, 81, 82, 83, 84, 85, 86, 87, 88, 101, 102, 103, 104, 105, 106, 107, 108, 109, 19, 20, 21, 22, 23, 24, 25, 26, 27, 36, 35, 34, 43, 44, 45, 18, 17, 16, 15, 14, 13, 12, 11, 10, 63, 62, 61, 79, 78, 77, 76, 75, 74, 95, 96, 97, 98, 99, 100, 9, 8, 7, 6, 5, 4, 3, 2, 1, 46, 47, 48, 49, 130, 129, 128, 127, 126, 125, 124, 123, 122, 143, 144, 145, 146, 147, 148, 149, 150, 151, 68, 69, 70, 71, 72, 73, 50, 51, 52, 53, 54, 55, 56, 57, 58, 89, 90, 91, 92, 93, 94, 121, 120, 119, 118, 117, 116, 115, 114, 113, 112, 111, 110, 59, 60, 142, 141, 140, 139, 138, 137, 136, 135, 134, 133, 132, 131];

  // Fetch the first array from the database
  $databaseArray = fetchDatabaseArray($conn);

  // Call the function to search for a matching value
  $slot = searchDatabaseArray($databaseArray, $searchArray);

  // If no match is found, handle the error
  if ($slot === null) {
      echo "<p>No available slot found.</p>";
      $conn->close();
      exit;
  }

  // If the form is submitted
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $userInput = $_POST['input'];
      $pnum = htmlspecialchars($userInput);

      // Insert the data into the database
      $sql = "INSERT INTO precord (s_ID, user_ID, plate_no) VALUES ('$slot', '$aydi', '$pnum')";
      if ($conn->query($sql) === TRUE) {
          echo "<script>
                  Swal.fire({
                      icon: 'success',
                      title: 'Plate Number Added Successfully',
                      text: 'Your record has been added.',
                      confirmButtonText: 'OK'
                  });
                </script>";
      } else {
          echo "<p>Error: " . $sql . "<br>" . $conn->error . "</p>";
      }

      // Update the pslot table to mark the slot as reserved
      $sqlUpdate = "UPDATE pslot SET s_status = 'Occupied' WHERE s_ID = '$slot'";
      if ($conn->query($sqlUpdate) === TRUE) {
          echo "";
      } else {
          echo "<p>Error updating slot status: " . $conn->error . "</p>";
      }

      $conn->close();
  }
  ?>
</main>
</body>
</html>
