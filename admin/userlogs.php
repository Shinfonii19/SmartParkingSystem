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
      input[type="date"]
   {
    background-color: #004FFF;
    color: white;
    border: none;
    padding: 0.5rem;
    border-radius: 5px;
  }

  input[type="date"]:focus
   {
    background-color: #004FFF;
    color: white;
    border: none;
    padding: 0.5rem;
    border-radius: 5px;
  }

  input[type="date"]::-webkit-calendar-picker-indicator {
    filter: invert(1);
  }
    .btn-pdf, .btn-excel {
    background-color: #004FFF;
    color: white;
    border: none;
    border-radius: 5px;
    padding: 8px 80px; /* Adjust padding for button size */
    margin-right: 5px; /* Add some margin between buttons */
    cursor: pointer;
    font-size: 1rem; /* Adjust font size */
  }

  /* Style for PDF and EXCEL buttons on hover */
  .btn-pdf:hover, .btn-excel:hover {
    background-color: #0034cb; /* Darker shade for hover effect */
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
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 border-bottom">
      <h1 class="h2">User Logs</h1>
    </div>
    <div class="row mt-3 mb-3">
      <div class="col-sm-3"><input type="date" id="dateInput" class="form-control mr-2"></div>
      <div class="col-sm-6"><button class="btn-pdf" onclick="downloadPDF()">PDF</button><button class="btn-excel" onclick="downloadExcel()">EXCEL</button></div>
      <div class="col-sm-3"><input type="text" id="searchInput" class="form-control" placeholder="Search by name, employee ID or role" style="margin: left;"></div>
    </div>

    <div class="form-container">
      <table class="table table-striped w-100" id="userTable">
        <thead>
          <tr>
            <th>Logs ID</th>
            <th>Employee ID</th>
            <th scope="col">Name</th>
            <th scope="col">Role</th>
            <th scope="col" class="sortable" data-sort="time_in">Time IN</th>
            <th scope="col" class="sortable" data-sort="time_out">Time OUT</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "parktb";

            try {
                $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $sql = "SELECT opelogs.log_ID, usertb.user_EID, usertb.user_name, usertb.user_role, opelogs.time_in, opelogs.time_out 
                        FROM opelogs 
                        INNER JOIN usertb ON opelogs.user_ID = usertb.user_ID;";
                $stmt = $conn->prepare($sql);
                $stmt->execute();

                if ($stmt->rowCount() > 0) {
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>
                                <td>" . htmlspecialchars($row["log_ID"]) . "</td>
                                <td>" . htmlspecialchars($row["user_EID"]) . "</td>
                                <td>" . htmlspecialchars($row["user_name"]) . "</td>
                                <td>" . htmlspecialchars($row["user_role"]) . "</td>
                                <td>" . htmlspecialchars($row["time_in"]) . "</td>
                                <td>" . htmlspecialchars($row["time_out"]) . "</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No results found</td></tr>";
                }
            } catch(PDOException $e) {
                echo "Error: " . $e->getMessage();
            }

            $conn = null;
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
  <!-- Custom JavaScript for sorting and filtering -->
<script>
  $(document).ready(function(){
    // On hover, show dropdown menu
    $('#navbarDropdown').hover(function(){
      $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeIn(500);
    }, function(){
      $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeOut(500);
    });

    // Filter table based on search input
    $('#searchInput').on('keyup', function() {
      var value = $(this).val().toLowerCase();
      $('#userTable tbody tr').filter(function() {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
      });
    });

    // Sort table based on column header click
    let sortDirection = {
      user_ID: true, // true means ascending, false means descending
      user_EID: true
    };

    function sortTable(table, column, asc = true) {
      const dirModifier = asc ? 1 : -1;
      const tBody = table.tBodies[0];
      const rows = Array.from(tBody.querySelectorAll('tr'));

      // Sort each row
      const sortedRows = rows.sort((a, b) => {
        const aColText = a.querySelector(`td:nth-child(${column + 1})`).textContent.trim();
        const bColText = b.querySelector(`td:nth-child(${column + 1})`).textContent.trim();

        // Parse to numbers if they are numerical values
        const aColNum = parseInt(aColText, 10);
        const bColNum = parseInt(bColText, 10);

        if (!isNaN(aColNum) && !isNaN(bColNum)) {
          return (aColNum - bColNum) * dirModifier;
        }

        return aColText > bColText ? (1 * dirModifier) : (-1 * dirModifier);
      });

      // Remove all existing rows from the table
      while (tBody.firstChild) {
        tBody.removeChild(tBody.firstChild);
      }

      // Re-add the newly sorted rows
      tBody.append(...sortedRows);

      // Remember the sort direction
      table.querySelectorAll('th').forEach(th => th.classList.remove('th-sort-asc', 'th-sort-desc'));
      table.querySelector(`th:nth-child(${column + 1})`).classList.toggle('th-sort-asc', asc);
      table.querySelector(`th:nth-child(${column + 1})`).classList.toggle('th-sort-desc', !asc);
    }

    // Add event listeners to table headers
    document.querySelectorAll('.table th.sortable').forEach(headerCell => {
      headerCell.addEventListener('click', () => {
        const tableElement = headerCell.parentElement.parentElement.parentElement;
        const headerIndex = Array.prototype.indexOf.call(headerCell.parentElement.children, headerCell);
        const currentIsAscending = headerCell.classList.contains('th-sort-asc');
        const dataSort = headerCell.getAttribute('data-sort');

        if (dataSort) {
          sortTable(tableElement, headerIndex, !currentIsAscending);
          sortDirection[dataSort] = !currentIsAscending;
        }
      });
    });
  });
</script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const getCellValue = (tr, idx) => tr.children[idx].innerText || tr.children[idx].textContent;

      const comparer = (idx, asc) => (a, b) => ((v1, v2) =>
        v1 !== '' && v2 !== '' && !isNaN(v1) && !isNaN(v2) ? v1 - v2 : v1.toString().localeCompare(v2)
      )(getCellValue(asc ? a : b, idx), getCellValue(asc ? b : a, idx));

      document.querySelectorAll('.sortable').forEach(th => th.addEventListener('click', (() => {
        const table = th.closest('table');
        const tbody = table.querySelector('tbody');
        Array.from(tbody.querySelectorAll('tr'))
          .sort(comparer(Array.from(th.parentNode.children).indexOf(th), this.asc = !this.asc))
          .forEach(tr => tbody.appendChild(tr));
        th.classList.toggle('th-sort-asc', this.asc);
        th.classList.toggle('th-sort-desc', !this.asc);
      })));

      // Search functionality
      document.getElementById('searchInput').addEventListener('input', function () {
        filterTable();
      });

      // Date input functionality
      document.getElementById('dateInput').addEventListener('input', function () {
        filterTable();
      });

      function filterTable() {
        const searchInput = document.getElementById('searchInput').value.toUpperCase();
        const dateInput = document.getElementById('dateInput').value;
        const rows = document.querySelector("#userTable tbody").rows;

        for (let i = 0; i < rows.length; i++) {
          const tdName = rows[i].cells[2].textContent.toUpperCase();
          const tdEmployeeID = rows[i].cells[1].textContent.toUpperCase();
          const tdRole = rows[i].cells[3].textContent.toUpperCase();
          const tdTimeIn = rows[i].cells[4].textContent;

          let display = true;

          if (searchInput && !(tdName.includes(searchInput) || tdEmployeeID.includes(searchInput) || tdRole.includes(searchInput))) {
            display = false;
          }

          if (dateInput && !tdTimeIn.startsWith(dateInput)) {
            display = false;
          }

          rows[i].style.display = display ? "" : "none";
        }
      }
    });
  </script>
  <script>
  // JavaScript function to download PDF
  function downloadPDF() {
    // Get the selected date
    var selectedDate = document.getElementById('dateInput').value;

    // Redirect to generate_pdf.php with selected date
    window.location.href = 'logspdf.php?date=' + selectedDate;
  }

  // Dummy function for Excel download
  function downloadExcel() {
    var selectedDate = document.getElementById('dateInput').value;
    window.location.href = 'logexcel.php?date=' + selectedDate;
  }
</script>


  </body>
  </html>
