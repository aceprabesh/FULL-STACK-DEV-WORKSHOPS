<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM courses WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$levels = $pdo->query('SELECT level_id, level_name FROM levels ORDER BY level_id')->fetchAll();

$errors = [];
$title = $record['title'];
$description = $record['description'];
$durationWeeks = $record['duration_weeks'];
$levelId = $record['level_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $durationWeeks = $_POST['duration_weeks'] ?? '';
    $levelId = $_POST['level_id'] ?? '';

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must be 100 characters or fewer.';
    }
    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    $durationWeeksInt = filter_var($durationWeeks, FILTER_VALIDATE_INT);
    if ($durationWeeksInt === false || $durationWeeksInt < 1) {
        $errors[] = 'Duration must be a whole number of weeks (1 or more).';
    }

    $validLevelIds = array_column($levels, 'level_id');
    $levelIdInt = filter_var($levelId, FILTER_VALIDATE_INT);
    if ($levelIdInt === false || !in_array($levelIdInt, $validLevelIds, true)) {
        $errors[] = 'Please choose a valid level.';
    }

    // ---- secure image upload (optional - keeps current image if not provided) ----
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }
    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE courses
                 SET title = :title,
                     description = :description,
                     image_path = COALESCE(:image, image_path),
                     image_alt = :alt,
                     duration_weeks = :duration,
                     level_id = :level
                 WHERE course_id = :id'
            );
            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile, // NULL keeps the current image
                'alt' => $title,
                'duration' => $durationWeeksInt,
                'level' => $levelIdInt,
                'id' => $id,
            ]);

            // Only remove the old file if it was an uploaded image (not a shared
            // seed image under images/, which other courses may still use).
            if ($imageFile !== null && !empty($record['image_path'])
                && !str_contains($record['image_path'], '/')) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['image_path']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}

$currentImageUrl = courseImageUrl($record['image_path']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit course - StudyNest</title>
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
    <h2>Edit course</h2>

    <?php if ($errors): ?>
      <ul class="errors">
        <?php foreach ($errors as $error): ?>
          <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="form-card">
      <label for="title">Title</label>
      <input type="text" id="title" name="title"
             value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>">

      <label for="description">Description</label>
      <textarea id="description" name="description"><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea>

      <label for="duration_weeks">Duration (weeks)</label>
      <input type="number" id="duration_weeks" name="duration_weeks" min="1"
             value="<?= htmlspecialchars((string) $durationWeeks, ENT_QUOTES, 'UTF-8') ?>">

      <label for="level_id">Level</label>
      <select id="level_id" name="level_id">
        <?php foreach ($levels as $level): ?>
          <option value="<?= (int) $level['level_id'] ?>"
            <?= (string) $levelId === (string) $level['level_id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($level['level_name'], ENT_QUOTES, 'UTF-8') ?>
          </option>
        <?php endforeach; ?>
      </select>

      <?php if ($currentImageUrl !== null): ?>
        <label>Current image</label>
        <img class="current-image" src="<?= htmlspecialchars($currentImageUrl, ENT_QUOTES, 'UTF-8') ?>"
             alt="<?= htmlspecialchars($record['image_alt'] ?? $title, ENT_QUOTES, 'UTF-8') ?>">
      <?php endif; ?>

      <label for="file">Replace image (JPG, PNG or WEBP, maximum 2 MB)</label>
      <input type="file" id="file" name="file"
             accept="image/jpeg,image/png,image/webp">

      <div class="form-actions">
        <button type="submit">Save changes</button>
      </div>
    </form>
  </div>

</body>
</html>
