<?php
require_once 'functions.php';

$featuredCourses = [
  [
    "title" => "Web Development",
    "description" => "HTML, CSS and JavaScript from the ground up.",
    "image" => "images/laptop.jpg",
    "alt" => "Student typing code on a laptop",
    "category" => [
      "Level" => "Beginner",
      "Length" => "6 weeks"
    ]
  ],
  [
    "title" => "Mathematics",
    "description" => "Algebra, calculus and statistics.",
    "image" => "images/book.jpg",
    "alt" => "Open mathematics textbook on a desk",
    "category" => [
      "Level" => "Beginner",
      "Length" => "5 weeks"
    ]
  ],
  [
    "title" => "Database Systems",
    "description" => "SQL, normalisation and design.",
    "image" => "images/library.jpg",
    "alt" => "Bookshelves in a university library",
    "category" => [
      "Level" => "Intermediate",
      "Length" => "4 weeks"
    ]
  ],
  [
    "title" => "Networking",
    "description" => "How data moves across the internet.",
    "image" => "images/laptop.jpg",
    "alt" => "Laptop set up for network study",
    "category" => [
      "Level" => "Intermediate",
      "Length" => "4 weeks"
    ]
  ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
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
          <li><a href="#beginner-courses">Beginner</a></li>
          <li><a href="#resources">Resources</a></li>
          <li><a href="#media">Multimedia</a></li>
          <li><a href="#announcements">Announcements</a></li>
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
          <a href="#beginner-courses" class="btn btn-secondary">Start as beginner</a>
        </div>
      </div>
      <div class="hero-media">
        <img src="images/library.jpg" alt="Library shelves filled with books">
      </div>
    </section>

    <div class="layout">

      <main>

        <!-- course grid -->
        <section id="courses">
          <div class="section-head">
            <h2>Courses</h2>
            <span class="section-count"><?= count($featuredCourses) ?> modules</span>
          </div>
          <div class="course-grid">
            <?php foreach ($featuredCourses as $course): ?>
              <article class="course">
                <img src="<?= htmlspecialchars($course["image"], ENT_QUOTES, "UTF-8") ?>" alt="<?= htmlspecialchars($course["alt"], ENT_QUOTES, "UTF-8") ?>">
                <div class="course-body">
                  <span class="course-meta <?= strtolower($course["category"]["Level"]) === "beginner" ? "is-beginner" : "" ?>">
                    <?= htmlspecialchars($course["category"]["Level"], ENT_QUOTES, "UTF-8") ?> &middot; <?= htmlspecialchars($course["category"]["Length"], ENT_QUOTES, "UTF-8") ?>
                  </span>
                  <h3><?= htmlspecialchars($course["title"], ENT_QUOTES, "UTF-8") ?></h3>
                  <p><?= htmlspecialchars($course["description"], ENT_QUOTES, "UTF-8") ?></p>
                  <a href="#">View course <span aria-hidden="true">&rarr;</span></a>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </section>

        <!-- beginner courses (array_filter) -->
        <section id="beginner-courses">
          <div class="section-head">
            <h2>Beginner Courses</h2>
            <span class="section-count"><?= count($beginnerCourses) ?> starter tracks</span>
          </div>
          <div class="course-grid">
            <?php foreach ($beginnerCourses as $course): ?>
              <article class="course">
                <img src="<?= htmlspecialchars($course["image"], ENT_QUOTES, "UTF-8") ?>" alt="<?= htmlspecialchars($course["alt"], ENT_QUOTES, "UTF-8") ?>">
                <div class="course-body">
                  <span class="course-meta is-beginner">
                    <?= htmlspecialchars($course["category"]["Level"], ENT_QUOTES, "UTF-8") ?> &middot; <?= htmlspecialchars($course["category"]["Length"], ENT_QUOTES, "UTF-8") ?>
                  </span>
                  <h3><?= htmlspecialchars($course["title"], ENT_QUOTES, "UTF-8") ?></h3>
                  <p><?= htmlspecialchars($course["description"], ENT_QUOTES, "UTF-8") ?></p>
                  <a href="#">View course <span aria-hidden="true">&rarr;</span></a>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </section>

        <!-- course at a glance (array_map + array_reduce) -->
        <section id="course-glance">
          <div class="section-head">
            <h2>Course at a Glance</h2>
            <span class="section-count"><?= htmlspecialchars(formatDuration($totalWeeks), ENT_QUOTES, "UTF-8") ?> total</span>
          </div>
          <div class="glance-card">
            <ul class="glance-list">
              <?php foreach ($courseSummaries as $summary): ?>
                <li><?= htmlspecialchars($summary, ENT_QUOTES, "UTF-8") ?></li>
              <?php endforeach; ?>
            </ul>
            <p class="total-time">Total study time: <strong><?= htmlspecialchars(formatDuration($totalWeeks), ENT_QUOTES, "UTF-8") ?></strong></p>
          </div>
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
          <li><a href="#beginner-courses">Beginner courses</a></li>
          <li><a href="#course-glance">Course at a glance</a></li>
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
