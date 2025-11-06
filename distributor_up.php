<?php
include_once('dbconnect/connect.php');
if (isset($_POST['submit'])) {
    $company_name = $_POST['company_name'];
    $license = $_POST['license'];
    $sub_sector = $_POST['sub-sector'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm-password'];

    // Validate inputs
    if (empty($company_name) || empty($license) || empty($sub_sector) || empty($password) || empty($confirm_password)) {
        echo "<script>alert('Please fill in all fields.');</script>";
    } elseif ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match.');</script>";
    } else {
        // Hash the password before storing
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        // Prepare and execute SQL query to insert distributor data
        try {
            $stmt = $conn->prepare("INSERT INTO `distributor`( `company_name`, `license_number`, `sub_sector`, `password`, `confirm_pass`) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $company_name, $license, $sub_sector, $hashed_password, $confirm_password);
            if ($stmt->execute()) {
                // Successful account creation
                echo "<script>alert('Distributor account created successfully!');</script>";
                header("Location: distributor_in.php");
                exit();
            } else {
                // Error in account creation
                echo "<script>alert('Error creating account. Please try again.');</script>";
            }
        } catch (Exception $e) {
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
    <title>Distributor Sign Up</title>
    <link rel="stylesheet" href="style/distributor_in.css">
</head>
<body>
    <div class="signup-container">
        <h2>Create Distributor Account</h2>
        <form action="distributor_up.php" method="POST">
            <div class="form-group">
                <label for="company">Company Name</label>
                <input type="text" id="company_name" name="company_name" required>
            </div>
            <div class="form-group">
                <label for="license">Business License Number</label>
                <input type="text" id="license" name="license" required>
            </div>
            <div class="form-group">
                <label for ="SUB-SECTOR">Sub-Sector
                <select id="sub-sector" name="sub-sector" required>
                    <option value="PUBLIC">PUBLIC</option>
                    <option value="NATIONAL PUBLIC">NATIONAL PUBLIC</option>
                    <option value="PRIVATE">PRIVATE</option>
                    <option value="NON-PROFIT ORGANIZATION">NGO</option>
                    <option value="INTERNATIONAL ORGANIZATION">INTERNATIONAL ORGANIZATION</option>
                    <option value="OTHER">OTHER</option>
                </select>
            </label>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="confirm-password">Confirm Password</label>
                <input type="password" id="confirm-password" name="confirm-password" required>
            </div>
            <button type="submit" name="submit">Create Account</button>
            <div class="terms">
                By creating an account, you agree to our <a href="#">Terms of Service</a>
            </div>
        </form>
        <a href="home.html" class="back-link">Back to Home</a>
    </div>
</body>
</html>