<?php
// driver_in.php: Driver Sign In Page
include('dbconnect/connect.php');
if(isset($_POST['submit'])) {
    // Handle form submission
    $license = $_POST['license'];
    $password = $_POST['password'];

    // Validate input (this is a simple example, consider using prepared statements for security)
    if(empty($license) || empty($password)) {
        echo "<script>alert('Please fill in all fields.');</script>";
    } else {
        // Check credentials against the database (fetch by license number only)
        $sql = "SELECT * FROM `driver` WHERE license_number = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $license);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            // Verify hashed password
            if (password_verify($password, $row['password'])) {
                // Successful login
                session_start();
                $_SESSION['driver_license'] = $row['license_number'];
                header("Location: driver.php");
                exit();
            } else {
                echo "<script>alert('Invalid license number or password.');</script>";
            }
        } else {
            echo "<script>alert('Invalid license number or password.');</script>";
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
    <title>Driver Sign In</title>
    <link rel="stylesheet" href="style/driver_in.css">
</head>
<body>
    <div class="login-container">
        <h2>Driver Sign In</h2>
        
        <form method="POST" action="driver_in.php" id="driverLoginForm">
            <div class="form-group">
                <label for="license">License Number</label>
                <input type="text" id="license" name="license" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" name="submit">Sign In</button>
        </form>
        
        <a href="home.html" class="home-link">← Back to Homepage</a>
    </div>

    <script>
    </script>
</body>
</html>