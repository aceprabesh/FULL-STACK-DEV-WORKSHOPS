<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT course_id, title, image_path FROM courses WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM courses WHERE course_id = :id');
        $del->execute(['id' => $id]);

        // Only remove the file if it was an uploaded image, not a shared seed
        // image under images/ that other courses may still reference.
        if (!empty($record['image_path']) && !str_contains($record['image_path'], '/')) {
            $path = __DIR__ . '/uploads/' . basename($record['image_path']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete course - StudyNest</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <div class="header-inner">
      <a href="index.php" class="logo">Study<span>Nest</span></a>
      <nav aria-label="Main navigation">
        <ul>
          <li><a href="index.php">Back to courses</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <div class="form-page">
    <h2>Delete course</h2>

    <?php if ($error): ?>
      <p class="errors"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <div class="form-card">
      <p>Are you sure you want to delete
         <strong><?= htmlspecialchars($record['title'], ENT_QUOTES, 'UTF-8') ?></strong>?</p>
      <form method="post">
        <div class="form-actions">
          <button type="submit" class="btn-danger">Yes, delete</button>
          <a href="index.php">Cancel</a>
        </div>
      </form>
    </div>
  </div>

</body>
</html>
