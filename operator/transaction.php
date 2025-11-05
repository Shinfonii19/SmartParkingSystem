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
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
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
    .btn-wide {
      width: 100%;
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
    <hr class="white-hr">
    <ul class="nav flex-column">
      <li class="nav-item">
        <a class="nav-link" href="a-dashboard.php?id=<?php echo $aydi; ?>">
          <i class="fas fa-chart-bar"></i> Dashboard
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="a-precord.php?id=<?php echo $aydi; ?>">
          <i class="fas fa-file-alt"></i> Parking Records
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="transaction.php?id=<?php echo $aydi; ?>">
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
    <h1 class="h2">Transaction Page</h1>
  </div>

  <div class="container-fluid h-100">
    <div class="row h-100">
      <div class="col-md-6 d-flex flex-column h-100">
        <div class="container-left flex-fill">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Slot Number</th>
                <th>Plate Number</th>
                <th>Time IN</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php
                 include "dbconn.php";
                 $currentTime = time();

                $sql = "SELECT r_ID, s_no, s_block, s_floor, plate_no, time_in, status
                        FROM precord
                        LEFT JOIN pslot
                        ON precord.s_ID = pslot.s_ID WHERE del_stat = '1' AND status = 'IN' ORDER BY expire DESC ";

                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["s_no"] . "</td>";
                        echo "<td>" . $row["plate_no"] . "</td>";
                        echo "<td>" . $row["time_in"] . "</td>";
                        echo "<td>" . $row["status"] . "</td>";
                        echo "<td> <a href='#' onclick='fetchRecordDetails(" . $row["r_ID"] . ", " . $aydi . ")'><img src='touchscreen.png' alt='Action'></a> </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No data found</td></tr>";
                }
              ?>
            </tbody>
          </table>
        </div>
      </div>
      <div class="col-md-6 d-flex flex-column h-100">
        <div class="container-right flex-fill"> 
          <h2 style="text-align: center;">RECEIPT</h2><hr><hr>
          <div class="receipt">
            <div class="receipt-head">
              <h2>Sm City Valenzuela</h2>
              <p>MC- Arthur Karuhatan NCR.</p>
              <p>THIRD DISTRICT</p>
              <p>CITY OF VALENZUELA</p>
              <p>Ticket Number: <span id="ticket-number"></span></p>
              <p>Plate Number: <span id="plate-number"></span></p>
              <h2>Car</h2>
            </div>
            <div class="receipt-content">
              <p>Cashier: <?php echo $name; ?></p>
              <p>Location: <span id="location"></span></p>
              <p>Time In: <span id="time-in"></span></p>
              <p>===============================</p>
              <p>Amount Due: <span id="amount-due"></span></p>
              <p>Payment: <span id="payment"></span></p>
              <p>Change: <span id="change"></span></p>
              <p>===============================</p>
            </div>
            <button id="proceed-to-pay" class="btn btn-primary" style="margin-left: 40%;">Proceed to Pay</button>
            <h3 id="thank-you-message" style="display: none;">Thank you and Drive Safe!</h3>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<!-- Bootstrap JS and dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>

<script>
function fetchRecordDetails(recordID, aydi) {
    $.ajax({
        url: 'fetch_record.php',
        type: 'GET',
        data: { id: recordID },
        success: function(response) {
            const data = JSON.parse(response);
            if (data.error) {
                alert(data.error);
            } else {
                // Update the receipt content
                $('#ticket-number').text('');
                $('#plate-number').text(data.plate_no);
                $('#time-in').text(data.time_in);
                $('#amount-due').text(data.price);
                $('#location').text(data.s_no); // Add actual location details if available
                $('#payment').text(''); // To be filled when payment is made
                $('#change').text(''); // To be filled when payment is made

                // Show the Proceed to Pay button
                $('#proceed-to-pay').show();
                $('#thank-you-message').hide();

                // Add event listener to the Proceed to Pay button
                $('#proceed-to-pay').off('click').on('click', function() {
                    proceedToPay(recordID, data.price, aydi);
                });
            }
        },
        error: function() {
            alert('Error fetching record details');
        }
    });
}

function proceedToPay(recordID, amountDue, aydi) {
    Swal.fire({
        title: 'Enter Payment',
        input: 'number',
        inputAttributes: {
            min: 0
        },
        showCancelButton: true,
        confirmButtonText: 'Submit',
        preConfirm: (payment) => {
            if (payment <= 0) {
                Swal.showValidationMessage('Payment must be greater than zero');
                return false;
            }
            return payment;
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const payment = result.value;
            const change = payment - amountDue;

            // Update the receipt with payment and change details
            $('#payment').text(payment);
            $('#change').text(change);

            // Insert transaction and update record
            $.ajax({
                url: 'process_payment.php',
                type: 'POST',
                data: {
                    aydi: aydi,
                    recordID: recordID,
                    payment: payment
                },
                success: function(response) {
                    const data = JSON.parse(response);
                    if (data.error) {
                        Swal.fire('Error', data.error, 'error');
                    } else {
                        // Update ticket number
                        $('#ticket-number').text(data.ticket_number);
                        $('#proceed-to-pay').hide();
                        $('#thank-you-message').show();
                        Swal.fire('Success', 'Payment processed successfully', 'success').then(() => {
                            // Generate PDF receipt
                            const form = $('<form>', {
                                action: 'generate_receipt.php',
                                method: 'POST',
                                target: '_blank'
                            }).append($('<input>', {
                                type: 'hidden',
                                name: 'name',
                                value: "<?php echo $name; ?>"
                            })).append($('<input>', {
                                type: 'hidden',
                                name: 'ticket_number',
                                value: data.ticket_number
                            })).append($('<input>', {
                                type: 'hidden',
                                name: 'plate_number',
                                value: data.plate_no
                            })).append($('<input>', {
                                type: 'hidden',
                                name: 'location',
                                value: $('#location').text()
                            })).append($('<input>', {
                                type: 'hidden',
                                name: 'time_in',
                                value: $('#time-in').text()
                            })).append($('<input>', {
                                type: 'hidden',
                                name: 'amount_due',
                                value: amountDue
                            })).append($('<input>', {
                                type: 'hidden',
                                name: 'payment',
                                value: payment
                            })).append($('<input>', {
                                type: 'hidden',
                                name: 'change',
                                value: change
                            }));

                            $('body').append(form);
                            form.submit();
                        });
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Error processing payment', 'error');
                }
            });
        }
    });
}


</script>

</body>
</html>
