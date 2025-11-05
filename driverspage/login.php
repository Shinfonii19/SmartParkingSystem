<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SM Valenzuela Parking</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="login.css">
  <script src="https://kit.fontawesome.com/3475efae5a.js" crossorigin="anonymous"></script>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<div class="container">
  <input type="checkbox" id="flip">
  <div class="cover">
    <div class="front">
      <img src="../sm.png" alt="">
      <div class="text">
        <span class="text-1">PARKING MONITORING</span>
        <span class="text-2">Monitor your parking status</span>
      </div>
    </div>
    <div class="back">
      <!--<img class="backImg" src="images/backImg.jpg" alt="">-->
      <div class="text">
        <span class="text-1">Complete miles of journey <br> with one step</span>
        <span class="text-2">Let's get started</span>
      </div>
    </div>
  </div>
  <div class="forms">
    <div class="form-content">
      <div class="login-form">
        <div class="image-title" style="margin-left:18%;"><img src="../sm.png" alt="Cinque Terre" width="150" height="150"></div>
        <div class="title" style="font-weight: bold;">Login</div>
        <form id="login-form" action="verify.php" method="POST">
          <div class="input-boxes">
            <div class="input-box">
              <i class="fa-solid fa-car-rear"></i>
              <input type="text" name="pnumber" placeholder="Enter plate number" required>
            </div>
            <div class="button input-box">
              <input type="submit" value="Enter">
            </div>
            <div class="text sign-up-text">Information about system <label for="flip">Click here</label></div>
          </div>
        </form>
      </div>
      <div class="signup-form">
        <div class="title" style="font-weight: bold;">Information</div>
        <form action="register.php" method="POST">
          <div class="input-boxes">
            <h5>• Must enter and pass to the entrance of parking.</h5>
            <hr>
            <h5>• Input your plate number and enter to access the monitoring page.</h5><hr>
            <h5>• In the monitoring page, it will display your parking information such as your Plate Number, Time In, and Fare.</h5><hr>
            <div class="text sign-up-text">Go to login - <label for="flip">Login now</label></div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Include SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- JavaScript for handling form submission -->
<script>
document.addEventListener("DOMContentLoaded", function() {
  // Handle form submission
  document.getElementById("login-form").addEventListener("submit", function(event) {
    event.preventDefault(); // Prevent the default form submission

    // Fetch the form data
    const formData = new FormData(this);

    // Send a POST request to verify.php
    fetch("verify.php", {
      method: "POST",
      body: formData
    })
    .then(response => response.json()) // Parse response as JSON
    .then(data => {
      // Check if the response indicates success
      if (data.success) {
        // If success, redirect to the dashboard
        window.location = data.redirect;
      } else {
        // If failure, show SweetAlert
        Swal.fire({
          icon: 'error',
          title: 'Oops...',
          text: 'You need to park first' // Customize the message as per your preference
        });
      }
    })
    .catch(error => {
      console.error('Error:', error);
    });
  });
});
</script>

</body>
</html>
