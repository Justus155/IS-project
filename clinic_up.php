<?php
include_once('dbconnect/connect.php');
if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $license = $_POST['license'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm-password'];
    // Validate inputs
    if(empty($name) || empty($license) || empty($password) || empty($confirm_password)) {
        echo "<script>alert('Please fill in all fields.');</script>";
    } elseif($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match.');</script>";
    } else {
        // Hash the password before storing
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        // Prepare and execute SQL query to insert clinic data
        try {
            $stmt = $conn->prepare("INSERT INTO clinics (name, license_number, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $license, $hashed_password);
            if($stmt->execute()) {
                // Successful account creation
                echo "<script>alert('Clinic account created successfully!');</script>";
                header("Location: clinic_in.php");
                exit();
            } else {
                // Error in account creation
                echo "<script>alert('Error creating account. Please try again.');</script>";
            }
        } catch(Exception $e) {
            echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Sign Up</title>
    <link rel="stylesheet" href="style/clinic_up.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
</head>
<body>
    <div class="signup-container">
        <h2>Clinic Sign Up</h2>
        <form action="clinic_up.php" method="POST">
            <div class="form-group">
                <label for="name">Clinic Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="license">License Number</label>
                <input type="text" id="license" name="license" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="confirm-password">Confirm Password</label>
                <input type="password" id="confirm-password" name="confirm-password" required>
            </div>
            <button type="submit"  name="submit">Sign Up</button>
        </form>
        <a href="home.html" class="back-link">Back to Home</a>
    </div>
</body>
</html>