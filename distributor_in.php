<?php
session_start();
include_once('dbconnect/connect.php');
if(isset($_POST['submit'])){
    $company_license = $_POST['company_license'];
    $password = $_POST['password'];

    try {
        // Fetch distributor by license number
        $stmt = $conn->prepare("SELECT `company_name`, `license_number`, `password` FROM `distributor` WHERE license_number = ?");
        $stmt->bind_param("s", $company_license);
        $stmt->execute();
        $result = $stmt->get_result();
        if($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            // Verify hashed password
            if (password_verify($password, $row['password'])) {
                // Successful login
                $_SESSION['distributor_logged_in'] = true;
                echo "<script>alert('Login successful!');</script>";
                header("Location: distributor.php");
                exit();
            } else {
                // Invalid credentials
                echo "<script>alert('Invalid license number or password.');</script>";
            }
        } else {
            // Invalid credentials
            echo "<script>alert('Invalid license number or password.');</script>";
        }
        $stmt->close();
    } catch (Exception $e) {
        echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Distributor Sign In</title>
    <link rel="stylesheet" href="style/distributor_in.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
</head>
<body>
    <div class="login-container">
        <h2>Distributor Sign In</h2>
        <form action="distributor_in.php" method="POST">
            <div class="form-group">
                <label for="username">Distributor_license</label>
                <input type="text" id="username" name="company_license" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <div class="forgot-password">
                    <a href="#">Forgot password?</a>
                </div>
            </div>
            <button type="submit" name="submit">Sign In</button>
        </form>
        <a href="home.html" class="back-link">Back to Home</a>
    </div>
</body>
</html>