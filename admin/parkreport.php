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
    main {
      margin-left: 250px;
      height: 100vh;
      overflow: hidden;
    }
    .chart-container {
      height: 40%;
    }
    .table-container {
      height: 43%;
      overflow-y: auto;
    }
    .form-container {
      margin-bottom: 10px;
    }
    .table-striped tbody tr:nth-of-type(odd) {
      background-color: rgba(0, 0, 0, 0.05);
    }
    .table-scroll {
      max-height: calc(45vh - 15px); /* 45% of viewport height minus 15px padding */
      overflow-y: auto;
    }
    .table-scroll table {
      width: 100%;
      border-collapse: collapse;
    }
    .table-scroll th,
    .table-scroll td {
      padding: 8px;
      border-bottom: 1px solid #ddd;
    }
    .table-scroll thead th {
      position: sticky;
      top: 0;
      background-color: #1B4DFF;
      color: white;
      z-index: 1;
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
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Parking Report</h1>
  </div>

  <div class="form-container">
    <form id="reportForm" method="post">
      <div class="form-row">
        <div class="form-group col-md-6">
          <label for="input-date">Select Date:</label>
          <?php
          // Pre-select today's date if not already selected
          $selectedDate = isset($_POST['input-date']) ? $_POST['input-date'] : date('Y-m-d');
          ?>
          <input type="date" id="input-date" name="input-date" class="form-control" value="<?php echo htmlspecialchars($selectedDate); ?>" required>
        </div>
        <div class="form-group col-md-3 d-flex align-items-end">
          <button type="button" class="btn btn-primary btn-block" onclick="downloadPDF()">PDF</button>
        </div>
        <div class="form-group col-md-3 d-flex align-items-end">
          <button type="button" class="btn btn-primary btn-block" onclick="downloadExcel()">EXCEL</button>
        </div>
      </div>
    </form>
  </div>

  <?php
  $selectedDate = isset($_POST['input-date']) ? $_POST['input-date'] : date('Y-m-d');
  $dateFrom = date('Y-m-01', strtotime($selectedDate));
  $dateTo = date('Y-m-t', strtotime($selectedDate));

  try {
    $pdo = new PDO('mysql:host=localhost;dbname=parktb', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // SQL for the chart
    $sqlChart = "SELECT date, COUNT(date) AS NUMBER, SUM(price) AS total FROM precord WHERE date BETWEEN :dateFrom AND :dateTo GROUP BY date";
    $stmtChart = $pdo->prepare($sqlChart);
    $stmtChart->bindParam(':dateFrom', $dateFrom);
    $stmtChart->bindParam(':dateTo', $dateTo);
    $stmtChart->execute();
    $chartResults = $stmtChart->fetchAll(PDO::FETCH_ASSOC);

    // SQL for the table
    $sqlTable = "SELECT r_ID, plate_no, price, time_in, time_out FROM precord WHERE date = :selectedDate";
    $stmtTable = $pdo->prepare($sqlTable);
    $stmtTable->bindParam(':selectedDate', $selectedDate);
    $stmtTable->execute();
    $tableResults = $stmtTable->fetchAll(PDO::FETCH_ASSOC);

    if ($chartResults) {
      // Prepare data for the chart
      $dates = [];
      $numbers = [];
      $backgroundColors = [];
      foreach ($chartResults as $row) {
        $dates[] = $row['date'];
        $numbers[] = $row['NUMBER'];
        // Different color for the selected date
        $backgroundColors[] = ($row['date'] == $selectedDate) ? 'rgba(0, 24, 255, 1)' : 'rgba(138, 188, 244, 0.6)';
      }
  ?>
      <div class="chart-container"><canvas id="collectionChart" width="800" height="180"></canvas></div>
      <div class="table-container table-scroll">
        <table class="table table-striped mt-2">
          <thead>
            <tr>
              <th>ID</th>
              <th>Plate No</th>
              <th>Price</th>
              <th>Time In</th>
              <th>Time Out</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($tableResults as $row): ?>
            <tr>
              <td><?php echo htmlspecialchars($row['r_ID']); ?></td>
              <td><?php echo htmlspecialchars($row['plate_no']); ?></td>
              <td><?php echo htmlspecialchars($row['price']); ?></td>
              <td><?php echo htmlspecialchars($row['time_in']); ?></td>
              <td><?php echo htmlspecialchars($row['time_out']); ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
  <?php
    } else {
      echo '<div class="alert alert-warning" role="alert">No records found for the selected date.</div>';
    }
  } catch (PDOException $e) {
    echo '<div class="alert alert-danger" role="alert">Database error: ' . htmlspecialchars($e->getMessage()) . '</div>';
  }
  ?>
</main>

<!-- Bootstrap JS and dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  $(document).ready(function(){
    // On hover, show dropdown menu
    $('#navbarDropdown').hover(function(){
      $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeIn(500);
    }, function(){
      $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeOut(500);
    });
  });

  // JavaScript code for submitting form when date is changed
  document.getElementById('input-date').addEventListener('change', function() {
    document.getElementById('reportForm').submit();
  });

  <?php if (!empty($dates) && !empty($numbers)): ?>
  const ctx = document.getElementById('collectionChart').getContext('2d');
  const collectionChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: <?php echo json_encode($dates); ?>,
      datasets: [{
        label: 'Number of Records',
        data: <?php echo json_encode($numbers); ?>,
        backgroundColor: <?php echo json_encode($backgroundColors); ?>,
        borderColor: 'rgba(75, 192, 192, 1)',
        borderWidth: 1
      }]
    },
    options: {
      scales: {
        x: {beginAtZero: true},
        y: {beginAtZero: true}
      }
    }
  });
  <?php endif; ?>

  // JavaScript function to download PDF
  function downloadPDF() {
    // Get the selected date
    var selectedDate = document.getElementById('input-date').value;

    // Redirect to generate_pdf.php with selected date
    window.location.href = 'prpdf.php?date=' + selectedDate;
  }

  // JavaScript function for Excel download
  function downloadExcel() {
    var selectedDate = document.getElementById('input-date').value;
    window.location.href = 'prexcel.php?date=' + selectedDate;
  }
</script>
</body>
</html>
