<?php
// driver_up.php: Driver Sign Up Page
include_once('dbconnect/connect.php'); // Include database connection
if(isset($_POST['submit'])) {
    // Handle form submission
    $firstName = $_POST['firstName'];
    $licenseNumber = $_POST['licenseNumber'];
    $phoneNumber = $_POST['phoneNumber'];
    $email = $_POST['email'];
    $vehicleNumber = $_POST['vehicleNumber'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    // Validate password match
    if ($password !== $confirmPassword) {
        echo "<script>alert('Passwords do not match.');</script>";
    } else {
        // Hash the password before storing
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        // Insert into database (assuming a table named 'driver')
        $sql = "INSERT INTO `driver`(`name`, `license_number`, `phone`, `email`, `vehicle_number`, `password`) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $firstName, $licenseNumber, $phoneNumber, $email, $vehicleNumber, $hashed_password);
        if($stmt->execute()) {
            echo "<script>alert('Account created successfully!');</script>";
            // Redirect to driver login page
            header("Location: driver_in.php");
            exit();
        } else {
            echo "<script>alert('Error creating account. Please try again.');</script>";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Sign Up</title>
    <link rel="stylesheet" href="style/driver_up.css">
</head>
<body>
    <div class="signup-container">
        <div class="signup-header">
            <h2>Create Driver Account</h2>
            <p>Register to start receiving delivery assignments</p>
        </div>
        
        <form id="driverSignupForm" method="POST" action="driver_up.php">
            <div class="form-row">
                <div class="form-group">
                    <label for="firstName">First Name</label>
                    <input type="text" id="firstName" name="firstName" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="licenseNumber">Driver's License Number</label>
                <input type="text" id="licenseNumber" name="licenseNumber" required>
            </div>
            
            <div class="form-group">
                <label for="phoneNumber">Phone Number</label>
                <input type="tel" id="phoneNumber" name="phoneNumber" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="vehicleNumber">Vehicle Registration Number</label>
                <input type="text" id="vehicleNumber" name="vehicleNumber" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <div class="password-requirements">
                    Password must be at least 8 characters with 1 number and 1 special character
                </div>
            </div>
            
            <div class="form-group">
                <label for="confirmPassword">Confirm Password</label>
                <input type="password" id="confirmPassword" name="confirmPassword" required>
                <div class="error-message" id="passwordError">
                    Passwords do not match
                </div>
            </div>
            
            <button type="submit" name="submit" class="btn btn-primary">Create Account</button>
        </form>
        
        <div class="login-link">
            Already have an account? <a href="driver_in.php">Sign in</a>
        </div>
    </div>

    <script>
        document.getElementById('driverSignupForm').addEventListener('submit', function(e) {
            // Validate password match
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const passwordError = document.getElementById('passwordError');
            if (password !== confirmPassword) {
                passwordError.style.display = 'block';
                // Prevent submission if passwords do not match
                e.preventDefault();
                return;
            } else {
                passwordError.style.display = 'none';
                // Allow normal form submission
            }
        });
        
        // Simple password strength indicator (could be enhanced)
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const requirements = [
                password.length >= 8,
                /\d/.test(password),
                /[!@#$%^&*]/.test(password)
            ];
            
            const metCount = requirements.filter(Boolean).length;
            const passwordReq = document.querySelector('.password-requirements');
            
            if (metCount === 3) {
                passwordReq.style.color = 'green';
            } else {
                passwordReq.style.color = 'var(--dark-gray)';
            }
        });
    </script>
</body>
</html>