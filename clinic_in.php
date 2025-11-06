<?php
session_start();
include_once('dbconnect/connect.php');
if(isset($_POST['license']) && isset($_POST['password'])) {
    $license = $_POST['license'];
    $password = $_POST['password'];

    // Validate inputs
    if(empty($license) || empty($password)) {
        echo "<script>alert('Please fill in all fields.');</script>";
    } else {
        // Prepare and execute SQL query to fetch user by license number
        $stmt = $conn->prepare("SELECT * FROM clinics WHERE license_number = ?");
        $stmt->bind_param("s", $license);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            // Verify hashed password
            if (password_verify($password, $row['password'])) {
                // Store license number in session
                $_SESSION['license_number'] = $license;
                // Successful login
                echo "<script>alert('Login successful!');</script>";
                // Redirect to clinic dashboard or home page
                header("Location: clinic.php");
                exit();
            } else {
                // Invalid credentials
                echo "<script>alert('Invalid license number or password.');</script>";
            }
        } else {
            // Invalid credentials
            echo "<script>alert('Invalid license number or password.');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <title>Clinic Sign In</title>
    <link rel="stylesheet" href="style/clinic_in.css">
</head>
<body>
    <div class="login-container">
        <h2>Clinic Sign In</h2>
        <form method="POST" action=>
            <div class="form-group">
                <label for="license">License Number</label>
                <input type="text" id="license" name="license" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Sign In</button>
        </form>
        <a href="home.html" class="back-link">Back to Home</a>
    </div>
</body>
</html>