<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login - Iveco Store</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <style>
    body {
      background: url('images/car.jpg') no-repeat center center fixed;
      background-size: cover;
    }
    #error-message {
      color: red;
      text-align: center;
      margin-top: 10px;
    }
    #suggestion-box {
      position: absolute;
      background: white;
      border: 1px solid #ccc;
      width: calc(100% - 2rem);
      max-height: 150px;
      overflow-y: auto;
      z-index: 1000;
    }
    #suggestion-box div {
      padding: 8px;
      cursor: pointer;
    }
    #suggestion-box div:hover {
      background: #f0f0f0;
    }
  </style>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const emailInput = document.querySelector('input[name="email"]');
      const passwordInput = document.querySelector('input[name="password"]');
      const suggestionBox = document.createElement('div');
      suggestionBox.id = 'suggestion-box';
      emailInput.parentNode.appendChild(suggestionBox);

      emailInput.addEventListener('input', () => {
        const email = emailInput.value;
        if (email.length > 0) {
          fetch(`process_login.php?email=${encodeURIComponent(email)}`)
            .then(response => response.json())
            .then(data => {
              suggestionBox.innerHTML = '';
              if (data.length > 0) {
                data.forEach(user => {
                  const div = document.createElement('div');
                  div.textContent = user.email; // Show only the email
                  div.addEventListener('click', () => {
                    emailInput.value = user.email;
                    passwordInput.value = user.password; // Autofill the password
                    suggestionBox.innerHTML = '';
                  });
                  suggestionBox.appendChild(div);
                });
                suggestionBox.style.display = 'block';
              } else {
                suggestionBox.style.display = 'none';
              }
            });
        } else {
          suggestionBox.style.display = 'none';
        }
      });

      document.addEventListener('click', (e) => {
        if (!suggestionBox.contains(e.target) && e.target !== emailInput) {
          suggestionBox.style.display = 'none';
        }
      });
    });
  </script>
</head>
<body class="flex items-center justify-center min-h-screen">

  <div class="bg-black bg-opacity-90 backdrop-blur-md p-10 rounded-2xl shadow-2xl w-full max-w-md">
    <h2 class="text-3xl font-bold mb-6 text-center text-white">WELCOME TO IVECO STORE</h2>

    <form method="POST" action="process_login.php" class="space-y-5">
      <div style="position: relative;">
        <input type="email" name="email"
          class="w-full p-3 rounded-lg bg-gray-800 text-white placeholder-gray-400 border border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500"
          placeholder="Email" autocomplete="off" required />
      </div>
      <div>
        <input type="password" name="password"
          class="w-full p-3 rounded-lg bg-gray-800 text-white placeholder-gray-400 border border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500"
          placeholder="Password" required />
      </div>

      <?php if (isset($_GET['error'])): ?>
        <div id="error-message">
          <?= htmlspecialchars($_GET['error']) ?>
        </div>
      <?php endif; ?>

      <button type="submit"
        class="w-full bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-lg font-semibold transition duration-300">
        Login
      </button>
    </form>
  </div>

</body>
</html>