<?php
require_once __DIR__ . '/../config/app.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

if (!empty($_SESSION['role'])) {
    $role = $_SESSION['role'];
    $redirect = $role === 'ADMIN' ? '/sss/public/admin' : 
                ($role === 'SUPERVISOR' ? '/sss/public/supervisor' : '/sss/public/resident');
    header('Location: ' . $redirect);
    exit;
}

$title = 'Login';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? bin2hex(random_bytes(16)), ENT_QUOTES) ?>">
  <title><?= htmlspecialchars($title) ?> • SSS</title>
  <link rel="stylesheet" href="../public/assets/css/styles.css">
</head>
<body>
  <nav class="topbar">
    <div class="brand">SSS</div>
    <ul class="nav">
      <li><a href="/sss/public/">Home</a></li>
      <li><a href="/sss/auth/login.php">Login</a></li>
    </ul>
  </nav>

  <main class="container">
    <div class="card" style="max-width:460px; margin:2rem auto;">
      <h2 style="margin-top:0">Sign in</h2>
      <form id="login-form" novalidate>
        <div class="form-field">
          <label for="username">Username</label>
          <input id="username" name="username" type="text" autocomplete="username" required>
        </div>
        <div class="form-field">
          <label for="password">Password</label>
          <input id="password" name="password" type="password" autocomplete="current-password" required>
        </div>
        <button class="button" type="submit">Login</button>
      </form>
      <p class="help" style="margin-top:1rem;">Test: admin/password, super1/password, res1/password</p>
    </div>
  </main>

  <script type="module">
    const form = document.getElementById('login-form');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      
      const username = document.getElementById('username').value.trim();
      const password = document.getElementById('password').value;

      if (!username || !password) {
        alert('Please enter username and password');
        return;
      }

      try {
        const response = await fetch('/sss/public/api/auth.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': csrfToken
          },
          body: JSON.stringify({
            action: 'login',
            username,
            password
          })
        });

        const data = await response.json();

        if (response.ok && data.ok) {
          const roleMap = {
            'ADMIN': '/sss/public/admin',
            'SUPERVISOR': '/sss/public/supervisor',
            'RESIDENT': '/sss/public/resident'
          };
          window.location.href = roleMap[data.role] || '/sss/public/';
        } else {
          alert(data.error || 'Login failed');
        }
      } catch (error) {
        console.error('Login error:', error);
        alert('Connection error. Check console.');
      }
    });
  </script>
</body>
</html>
