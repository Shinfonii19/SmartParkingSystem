<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <title>Login</title>
    <link rel="stylesheet" href="log.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>

<div class="container">
    <input type="checkbox" id="flip">
    <div class="cover">
        <div class="front">
            <img src="smlogo.png" alt="">
            <div class="text">
                <span class="text-1"></span>
                <span class="text-2"></span>
            </div>
        </div>
        <div class="back">
            <div class="text">
                <span class="text-1">Complete miles of journey <br> with one step</span>
                <span class="text-2">Let's get started</span>
            </div>
        </div>
    </div>
    <div class="forms">
        <div class="form-content">
            <div class="login-form">
                <div class="title">Parking Management System</div>
                <form id="loginForm" action="verify.php" method="POST">
                    <div class="input-boxes">
                        <div class="input-box">
                            <i class="fas fa-envelope"></i>
                            <input type="text" name="email" placeholder="Enter your email" required>
                        </div>
                        <div class="input-box">
                            <i class="fas fa-lock"></i>
                            <input type="password" minlength="8" maxlength="20" name="password" placeholder="Enter your password" required>
                        </div>
                        <div class="text"><a href="forget.php">Forgot password?</a></div>
                        <div class="button input-box">
                            <input type="submit" value="Login">
                        </div>
                        <div class="text sign-up-text">Don't have an account? <label for="flip">Signup now</label></div>
                    </div>
                </form>
            </div>

            <div class="signup-form">
                <div class="title">Signup</div>
                <form id="myForm2" action="register.php" method="POST">
                    <div class="input-boxes">
                        <div class="input-box">
                            <i class="fas fa-id-card"></i>
                            <input type="text" id="employee_id" name="employee_id" placeholder="Enter your Employee ID" required>
                        </div>
                        <div class="input-box">
                            <i class="fas fa-user"></i>
                            <input type="text" id="name" name="name" placeholder="Enter your Full Name" pattern="[A-Za-z ]+" title="Name should contain only letters and spaces" required>
                        </div>
                        <div class="input-box">
                            <i class="fas fa-envelope"></i>
                            <input type="email" id="email" name="email" placeholder="Enter your Email" required>
                            <span id="email-error" class="error"></span>
                        </div>
                        <div class="input-box">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="password" minlength="8" maxlength="20" name="password" placeholder="Enter your Password" required>
                            <button class="password-toggle" type="button" onclick="togglePassword()">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                        <div class="button input-box">
                            <input type="submit" value="Register">
                        </div>
                        <div class="text sign-up-text">Already have an account? <label for="flip">Login now</label></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function(event) {
    event.preventDefault();
    var form = this;
    var formData = new FormData(form);
    
    fetch('verify.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'pending') {
            swal('Registration Pending', data.message, 'info');
        } else if (data.status === 'success') {
            if (data.role === 'admin') {
                window.location.href = 'admin/a-pinfo.php?id=' + data.id;
            } else {
                window.location.href = 'operator/a-dashboard.php?id=' + data.id;
            }
        } else {
            swal('Error', data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        swal('Error', 'An error occurred while processing your request.', 'error');
    });
});

document.getElementById('myForm2').addEventListener('submit', function(event) {
    event.preventDefault();
    
    var url = 'register.php';
    var formData = new FormData(this);
    var emailInput = document.getElementById('email');
    var emailError = document.getElementById('email-error');
    var emailValue = emailInput.value.trim();

    if (!emailValue.endsWith('@gmail.com')) {
        emailError.textContent = 'Please enter a valid Gmail address.';
        return;
    } else {
        emailError.textContent = '';
    }

    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        swal(data).then(() => {
            document.getElementById('flip').checked = false;
        });
    })
    .catch(error => {
        console.error('Error:', error);
    });
});

function togglePassword() {
    var x = document.getElementById("password");
    if (x.type === "password") {
        x.type = "text";
    } else {
        x.type = "password";
    }
}
</script>

</body>
</html>
