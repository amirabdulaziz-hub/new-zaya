<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'zaya_accounts');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all accounts
$result = $conn->query("SELECT email FROM accounts");
$accounts = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $accounts[] = $row['email'];
    }
}

// Get logged-in user (replace this logic with session-based authentication if needed)
$loggedInUser = isset($_COOKIE['loggedInUser']) ? $_COOKIE['loggedInUser'] : "None";

// Remove an account if requested
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['removeAccount'])) {
        $emailToRemove = $_POST['removeAccount'];
        $stmt = $conn->prepare("DELETE FROM accounts WHERE email = ?");
        $stmt->bind_param('s', $emailToRemove);
        $stmt->execute();
        $stmt->close();

        // Refresh page after deletion
        header("Location: setting.php");
        exit;
    }

    if (isset($_POST['removeLoggedIn'])) {
        if ($loggedInUser !== "None") {
            $stmt = $conn->prepare("DELETE FROM accounts WHERE email = ?");
            $stmt->bind_param('s', $loggedInUser);
            $stmt->execute();
            $stmt->close();

            // Clear logged-in user and refresh page
            setcookie("loggedInUser", "", time() - 3600, "/"); // Delete the cookie
            header("Location: setting.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Zaya Accounts</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <style>
    body {
      background: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80') no-repeat center center fixed;
      background-size: cover;
    }
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      height: 100%;
      width: 250px;
      background-color: white;
      box-shadow: 2px 0px 5px rgba(0, 0, 0, 0.2);
      transform: translateX(-100%);
      transition: transform 0.3s ease-in-out;
      z-index: 50;
    }
    .sidebar.open {
      transform: translateX(0);
    }
    .page-content {
      margin-left: 0;
      transition: margin-left 0.3s ease-in-out;
    }
    .page-content.sidebar-open {
      margin-left: 250px;
    }
  </style>
</head>
<body class="flex flex-col min-h-screen">

  <!-- Sidebar -->
  <div id="sidebar" class="sidebar">
    <ul class="space-y-4 p-4">
      <li><a href="zayalogin.php" class="block text-lg font-bold hover:underline">LogOut</a></li>
      <li><a href="homezaya.html" class="block text-lg font-bold hover:underline">Home</a></li>
    </ul>
  </div>

  <!-- Page Content -->
  <div id="pageContent" class="flex-1 page-content">

    <!-- Header -->
    <header class="flex items-center justify-between bg-gray-900 text-white p-4 shadow-md">
      <h1 class="text-xl font-bold">Zaya Accounts</h1>
      <button id="hamburger" class="text-2xl focus:outline-none">&#9776;</button>
    </header>

    <!-- Main Content -->
    <main class="flex flex-wrap justify-center gap-10 p-10">

      <!-- Create New Account Section -->
      <div class="w-96 bg-white bg-opacity-90 backdrop-blur-md p-10 rounded-xl shadow-2xl">
        <h2 class="text-3xl font-bold mb-6 text-center text-gray-800">Create New Account</h2>

        <?php if (isset($_GET['error'])): ?>
          <div class="text-red-500 text-center mb-4">
            <?= htmlspecialchars($_GET['error']) ?>
          </div>
        <?php endif; ?>

        <form method="POST" action="process_account.php">
          <input name="username" type="text" placeholder="Username (Email)"
            class="w-full mb-4 px-4 py-3 rounded-lg bg-gray-100 text-gray-800 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" required />

          <input name="password" type="password" placeholder="Password (3–8 characters)"
            class="w-full mb-4 px-4 py-3 rounded-lg bg-gray-100 text-gray-800 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" required />

          <button type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-semibold transition duration-300">
            Add Account
          </button>
        </form>
      </div>

      <!-- Logged-in and Registered Accounts Section -->
      <div class="w-96 bg-white bg-opacity-90 backdrop-blur-md p-10 rounded-xl shadow-2xl">
        <h2 class="text-3xl font-bold mb-6 text-center text-gray-800">Logged-in Accounts</h2>
        <?php if ($loggedInUser !== "None"): ?>
          <p class="text-lg font-semibold text-blue-600 mb-4">Logged-in Account: <?= htmlspecialchars($loggedInUser) ?></p>
          <form method="POST" class="text-center mb-6">
            <button type="submit" name="removeLoggedIn"
              class="w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-lg font-semibold transition duration-300">
              Remove Logged-in Account
            </button>
          </form>
        <?php endif; ?>

        <h3 class="text-xl text-gray-700 mb-2">Registered Accounts:</h3>
        <?php if (empty($accounts)): ?>
          <p class="text-center text-gray-600">No accounts registered.</p>
        <?php else: ?>
          <ul class="list-disc pl-5">
            <?php foreach ($accounts as $account): ?>
              <li class="flex justify-between items-center">
                <span><?= htmlspecialchars($account) ?></span>
                <form method="POST" style="display: inline;">
                  <button type="submit" name="removeAccount" value="<?= htmlspecialchars($account) ?>"
                    class="text-red-600 hover:text-red-800 transition">Delete</button>
                </form>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>

    </main>
  </div>

  <script>
    const sidebar = document.getElementById('sidebar');
    const hamburger = document.getElementById('hamburger');
    const pageContent = document.getElementById('pageContent');

    hamburger.addEventListener('click', () => {
      sidebar.classList.toggle('open');
      pageContent.classList.toggle('sidebar-open');
    });
  </script>
</body>
</html>