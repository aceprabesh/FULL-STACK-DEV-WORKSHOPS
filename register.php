<?php
require 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        // username already taken?
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );
            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - StudyNest</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <div class="header-inner">
      <a href="index.php" class="logo">Study<span>Nest</span></a>
      <nav aria-label="Main navigation">
        <ul>
          <li><a href="index.php">Back to courses</a></li>
          <li><a href="login.php">Login</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <div class="form-page">
    <h2>Register</h2>

    <?php if ($error): ?>
      <ul class="errors">
        <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
      </ul>
    <?php endif; ?>

    <form method="post" class="form-card">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" placeholder="Username">

      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="Password">

      <div class="form-actions">
        <button type="submit">Register</button>
      </div>
    </form>
  </div>

</body>
</html>
