<?php
$activePage = 'semesters';
$pageTitle = 'Semesters';
$searchPlaceholder = 'Search semester or course...';
$studentName = 'Banin';
$studentRole = 'Student';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>DAMS | Semesters</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/pages/semesters.css?v=20260715-3" />
</head>

<body>
  <div class="app-layout">
    <?php include __DIR__ . '/../includes/sidebar-student.php'; ?>

    <main class="main-wrapper">
      <?php include __DIR__ . '/../includes/navbar-student.php'; ?>

      <section class="journey-head">
        <h3>My Academic Journey</h3>
        <p>View current, completed, and upcoming semesters.</p>
      </section>

      <section class="semester-grid" aria-label="Semester cards">
        <article class="semester-card completed">
          <div class="card-top">
            <h4>Semester 1</h4>
            <span class="badge badge-completed">Completed</span>
          </div>
          <div class="stats">
            <div><strong>5</strong><span>Courses</span></div>
            <div><strong>18</strong><span>Credits</span></div>
            <div><strong>100%</strong><span>Completed</span></div>
          </div>
          <div class="progress-bar"><span style="--w:100%"></span></div>
          <div class="chips"><span>Programming Basics</span><span>Math</span><span>English</span></div>
          <a href="semester.php?semester=1" class="open-btn">Open Semester</a>
        </article>

        <article class="semester-card completed">
          <div class="card-top">
            <h4>Semester 2</h4>
            <span class="badge badge-completed">Completed</span>
          </div>
          <div class="stats">
            <div><strong>6</strong><span>Courses</span></div>
            <div><strong>20</strong><span>Credits</span></div>
            <div><strong>100%</strong><span>Completed</span></div>
          </div>
          <div class="progress-bar"><span style="--w:100%"></span></div>
          <div class="chips"><span>Software Eng</span><span>Networks</span><span>Data Analysis</span></div>
          <a href="semester.php?semester=2" class="open-btn">Open Semester</a>
        </article>

        <article class="semester-card active">
          <div class="card-top">
            <h4>Semester 3</h4>
            <span class="badge badge-active">Active</span>
          </div>
          <div class="stats">
            <div><strong>5</strong><span>Courses</span></div>
            <div><strong>19</strong><span>Credits</span></div>
            <div><strong>82%</strong><span>Completed</span></div>
          </div>
          <div class="progress-bar"><span style="--w:82%"></span></div>
          <div class="chips"><span>WMAP</span><span>WMAMD</span><span>MAD</span></div>
          <a href="semester.php?semester=3" class="open-btn">Open Semester</a>
        </article>

        <article class="semester-card upcoming">
          <div class="card-top">
            <h4>Semester 4</h4>
            <span class="badge badge-upcoming">Upcoming</span>
          </div>
          <div class="stats">
            <div><strong>5</strong><span>Courses</span></div>
            <div><strong>18</strong><span>Credits</span></div>
            <div><strong>0%</strong><span>Completed</span></div>
          </div>
          <div class="progress-bar"><span style="--w:0%"></span></div>
          <div class="chips"><span>Cloud Basics</span><span>Mobile Dev</span><span>Cybersecurity</span></div>
          <a href="semester.php?semester=4" class="open-btn">Open Semester</a>
        </article>

        <article class="semester-card upcoming">
          <div class="card-top">
            <h4>Semester 5</h4>
            <span class="badge badge-upcoming">Upcoming</span>
          </div>
          <div class="stats">
            <div><strong>4</strong><span>Courses</span></div>
            <div><strong>15</strong><span>Credits</span></div>
            <div><strong>0%</strong><span>Completed</span></div>
          </div>
          <div class="progress-bar"><span style="--w:0%"></span></div>
          <div class="chips"><span>Capstone</span><span>Research</span><span>Industry Prep</span></div>
          <a href="semester.php?semester=5" class="open-btn">Open Semester</a>
        </article>
      </section>
    </main>
  </div>

  <script src="/assets/js/semesters.js"></script>
</body>

</html>
