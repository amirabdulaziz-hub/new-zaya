<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'zaya_accounts');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle AJAX request for email suggestions
if (isset($_GET['email'])) {
    $email = $_GET['email'];
    $stmt = $conn->prepare("SELECT email, password FROM accounts WHERE email LIKE CONCAT(?, '%')");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row; // Includes both email and password
    }

    header('Content-Type: application/json');
    echo json_encode($data);
    exit();
}

// Get form data (for login)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Fetch user
    $stmt = $conn->prepare("SELECT * FROM accounts WHERE email = ? AND password = ?");
    $stmt->bind_param('ss', $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Success - Redirect to homepage
        header("Location: homezaya.html");
    } else {
        // Error - Redirect back to login with error
        $error = "Invalid email or password.";
        header("Location: zayalogin.php?error=" . urlencode($error));
    }

    $stmt->close();
    $conn->close();
}
?>