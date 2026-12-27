<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 6;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'c.title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'c.level_id = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM courses c JOIN levels l ON c.level_id = l.level_id';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT c.course_id, c.title, c.description, c.image_path, c.image_alt,
               c.duration_weeks, c.level_id, l.level_name'
     . $fromSql . $whereSql
     . ' ORDER BY c.course_id DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

$levels = $pdo->query('SELECT level_id, level_name FROM levels ORDER BY level_id')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StudyNest - Student Learning Resource Platform</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- top bar: logo + nav -->
  <header>
    <div class="header-inner">
      <a href="#home" class="logo">Study<span>Nest</span></a>
      <nav aria-label="Main navigation">
        <ul>
          <li><a href="#home">Home</a></li>
          <li><a href="#courses">Courses</a></li>
          <li><a href="add.php">Add course</a></li>
          <li><a href="#resources">Resources</a></li>
          <li><a href="#media">Multimedia</a></li>
          <li><a href="#announcements">Announcements</a></li>
          <?php if (isset($_SESSION['user_id'])): ?>
            <li><span class="nav-user">Hi, <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></span></li>
            <li><a href="logout.php">Logout</a></li>
          <?php else: ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Register</a></li>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
  </header>

  <div class="page-wrap">

    <!-- hero / intro -->
    <section id="home" class="hero">
      <div class="hero-text">
        <span class="hero-tag">5CS045 &middot; Student Learning Hub</span>
        <h1>Learn anytime, anywhere</h1>
        <p>Free notes, structured courses, and study media to help you stay consistent and pass your exams.</p>
        <div class="hero-actions">
          <a href="#courses" class="btn">Browse courses</a>
          <a href="add.php" class="btn btn-secondary">Add a course</a>
        </div>
      </div>
      <div class="hero-media">
        <img src="images/library.jpg" alt="Library shelves filled with books">
      </div>
    </section>

    <div class="layout">

      <main>

        <!-- course grid: now backed by the database (Week 4) -->
        <section id="courses">
          <div class="section-head">
            <h2>Courses</h2>
            <span class="section-count"><?= $totalRecords ?> module<?= $totalRecords === 1 ? '' : 's' ?></span>
          </div>

          <form method="get" action="index.php" class="course-search">
            <input type="search" name="q" placeholder="Search courses"
                   value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">
            <select name="filter">
              <option value="">All levels</option>
              <?php foreach ($levels as $level): ?>
                <option value="<?= (int) $level['level_id'] ?>"
                  <?= $filter !== '' && (int) $filter === (int) $level['level_id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($level['level_name'], ENT_QUOTES, 'UTF-8') ?>
                </option>
              <?php endforeach; ?>
            </select>
            <button type="submit">Search</button>
            <a href="index.php">Reset</a>
          </form>

          <?php if (!$rows): ?>
            <p class="no-records">No records found.</p>
          <?php endif; ?>

          <div class="course-grid">
            <?php foreach ($rows as $row): ?>
              <article class="course">
                <?php $imageUrl = courseImageUrl($row['image_path']); ?>
                <?php if ($imageUrl !== null): ?>
                  <img src="<?= htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') ?>"
                       alt="<?= htmlspecialchars($row['image_alt'] ?? $row['title'], ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
                <div class="course-body">
                  <span class="course-meta <?= strtolower($row['level_name']) === 'beginner' ? 'is-beginner' : '' ?>">
                    <?= htmlspecialchars($row['level_name'], ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars(formatDuration($row['duration_weeks']), ENT_QUOTES, 'UTF-8') ?>
                  </span>
                  <h3><?= htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                  <p><?= htmlspecialchars($row['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                  <div class="course-actions">
                    <a href="edit.php?id=<?= (int) $row['course_id'] ?>">Edit</a>
                    <a href="delete.php?id=<?= (int) $row['course_id'] ?>" class="delete-link">Delete</a>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          </div>

          <?php if ($totalPages > 1): ?>
            <div class="pagination">
              <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php
                  $linkParams = ['page' => $i];
                  if ($search !== '') {
                      $linkParams['q'] = $search;
                  }
                  if ($filter !== '') {
                      $linkParams['filter'] = $filter;
                  }
                  $url = 'index.php?' . http_build_query($linkParams);
                ?>
                <a href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>"
                   class="<?= $i === $page ? 'is-current' : '' ?>"><?= $i ?></a>
              <?php endfor; ?>
            </div>
          <?php endif; ?>
        </section>

        <!-- downloadable materials -->
        <section id="resources">
          <div class="section-head">
            <h2>Study Materials</h2>
            <span class="section-count">Downloads</span>
          </div>
          <div class="resource-list">

            <article class="resource">
              <figure>
                <img src="images/book.jpg" alt="Open book on a desk">
                <figcaption>Lecture Notes</figcaption>
              </figure>
              <p>Weekly notes for every module, ready to download.</p>
            </article>

            <article class="resource">
              <figure>
                <img src="images/laptop.jpg" alt="Student typing on a laptop">
                <figcaption>Practice Exercises</figcaption>
              </figure>
              <p>Short exercises to check your understanding after each topic.</p>
            </article>

          </div>
        </section>

        <!-- video + audio -->
        <section id="media">
          <div class="section-head">
            <h2>Multimedia</h2>
            <span class="section-count">Video &amp; Audio</span>
          </div>
          <div class="media-grid">
            <div class="media-item">
              <h3>Study Tip Video</h3>
              <video controls poster="images/laptop.jpg">
                <source src="media/study-clip.mp4" type="video/mp4">
                Your browser does not support video.
              </video>
            </div>

            <div class="media-item">
              <h3>Focus Music</h3>
              <audio controls>
                <source src="media/study-music.mp3" type="audio/mpeg">
                Your browser does not support audio.
              </audio>
            </div>
          </div>
        </section>

        <!-- announcements -->
        <section id="announcements">
          <div class="section-head">
            <h2>Announcements</h2>
            <span class="section-count">Latest updates</span>
          </div>
          <ul class="announcement-list">
            <li><strong>12 Jan</strong><span>New database module notes added.</span></li>
            <li><strong>05 Jan</strong><span>Library opens late during exam week.</span></li>
            <li><strong>28 Dec</strong><span>Winter break starts.</span></li>
          </ul>
        </section>

      </main>

      <!-- sidebar -->
      <aside>
        <h2>On This Page</h2>
        <ul class="jump-list">
          <li><a href="#courses">Courses</a></li>
          <li><a href="#resources">Study materials</a></li>
          <li><a href="#media">Multimedia</a></li>
          <li><a href="#announcements">Announcements</a></li>
        </ul>

        <h2>About</h2>
        <p class="about-text">StudyNest is a small, student-run collection of notes, courses and media, built to make studying a bit less chaotic.</p>
      </aside>

    </div>

  </div>

  <footer>
    <p>&copy; 2026 StudyNest. Built for 5CS045 Full Stack Web Development.</p>
  </footer>

</body>
</html>
