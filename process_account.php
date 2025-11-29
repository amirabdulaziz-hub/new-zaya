<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'zaya_accounts');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$username = $_POST['username'];
$password = $_POST['password'];

// Validate inputs
if (!filter_var($username, FILTER_VALIDATE_EMAIL)) {
    header("Location: setting.php?error=" . urlencode("Invalid email format."));
    exit;
}

if (strlen($password) < 3 || strlen($password) > 8) {
    header("Location: setting.php?error=" . urlencode("Password must be between 3 and 8 characters."));
    exit;
}

// Check if username exists
$sql = "SELECT * FROM accounts WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Username exists
    header("Location: setting.php?error=" . urlencode("Username already exists."));
    exit;
}

// Insert new account
$sql = "INSERT INTO accounts (email, password) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ss', $username, $password);

if ($stmt->execute()) {
    // Redirect to login page after success
    header("Location: zayalogin.php");
    exit;
} else {
    header("Location: setting.php?error=" . urlencode("Error creating account: " . $stmt->error));
    exit;
}

$stmt->close();
$conn->close();
?>