<?php
$semesterNumber = (int) ($_GET['semester'] ?? 3);

if ($semesterNumber < 1 || $semesterNumber > 5) {
  $semesterNumber = 3;
}

$activePage = 'semesters';
$pageTitle = 'Semester ' . $semesterNumber;
$searchPlaceholder = 'Search course or assignment...';
$studentName = 'Banin';
$studentRole = 'Student';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>DAMS | Semester <?= htmlspecialchars((string) $semesterNumber) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/pages/semester.css?v=20260715-3" />
</head>

<body>
  <div class="app-layout">
    <?php include __DIR__ . '/../includes/sidebar-student.php'; ?>

    <main class="main-content">
      <?php include __DIR__ . '/../includes/navbar-student.php'; ?>

      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="semesters.php">Semesters</a>
        <span>/</span>
        <span>Semester <?= htmlspecialchars((string) $semesterNumber) ?></span>
      </nav>

      <section class="hero card">
        <div class="hero-head">
          <h3>Semester <?= htmlspecialchars((string) $semesterNumber) ?> Overview</h3>
          <span class="badge"><?= $semesterNumber === 3 ? 'Active Semester' : 'Semester Details' ?></span>
        </div>
        <div class="hero-stats">
          <div><strong>5</strong><span>Courses</span></div>
          <div><strong>19</strong><span>Credits</span></div>
          <div><strong>82%</strong><span>Completed</span></div>
        </div>
        <div class="progress-wrap">
          <div class="progress"><span style="--w:82%"></span></div>
          <p>Current semester learning progress.</p>
        </div>
      </section>

      <section class="section-head">
        <h3>My Courses</h3>
        <p>Access learning materials, assignments, and grades for this semester.</p>
      </section>

      <section class="course-grid">
        <article class="course-card">
          <h4>Web Mobile Application Prototype</h4>
          <div class="tags"><span>JPK</span><span>IPA4152</span><span>2 Credits</span></div>
          <div class="instructor">
            <span class="avatar-sm" aria-hidden="true">MK</span>
            <p>En. Mohd Khairulnizam Bin Mohd Salleh</p>
          </div>
          <div class="course-stats"><span>12 Materials</span><span>4 Assignments</span><span>2 Due This Week</span></div>
          <div class="progress"><span style="--w:76%"></span></div>
          <small>76% completed</small>
          <a href="course.php?tab=overview" class="open-btn">Open Course</a>
        </article>

        <article class="course-card">
          <h4>Web Mobile Application Mock-Up Design</h4>
          <div class="tags"><span>JPK</span><span>IPA4143</span><span>3 Credits</span></div>
          <div class="instructor">
            <span class="avatar-sm" aria-hidden="true">SE</span>
            <p>Ts. Sheikh Ezamuddin Bin Sheikh Mohd Mustaffa</p>
          </div>
          <div class="course-stats"><span>10 Materials</span><span>3 Assignments</span><span>1 Due This Week</span></div>
          <div class="progress"><span style="--w:68%"></span></div>
          <small>68% completed</small>
          <a href="course.php?tab=overview" class="open-btn">Open Course</a>
        </article>

        <article class="course-card">
          <h4>Mobile Application Design</h4>
          <div class="tags"><span>JPK</span><span>IPA4123</span><span>3 Credits</span></div>
          <div class="instructor">
            <span class="avatar-sm" aria-hidden="true">TM</span>
            <p>YM Tengku Muzlina Hanim Binti Tengku Semara</p>
          </div>
          <div class="course-stats"><span>14 Materials</span><span>5 Assignments</span><span>2 Due This Week</span></div>
          <div class="progress"><span style="--w:84%"></span></div>
          <small>84% completed</small>
          <a href="course.php?tab=overview" class="open-btn">Open Course</a>
        </article>

        <article class="course-card">
          <h4>Mobile Application Mock-Up Design</h4>
          <div class="tags"><span>JPK</span><span>IPA4113</span><span>3 Credits</span></div>
          <div class="instructor">
            <span class="avatar-sm" aria-hidden="true">RS</span>
            <p>Tc. Rosnidaini Binti Shudin</p>
          </div>
          <div class="course-stats"><span>9 Materials</span><span>3 Assignments</span><span>1 Due This Week</span></div>
          <div class="progress"><span style="--w:57%"></span></div>
          <small>57% completed</small>
          <a href="course.php?tab=overview" class="open-btn">Open Course</a>
        </article>

        <article class="course-card">
          <h4>NCS Core Ability Level 3</h4>
          <div class="tags"><span>JTM</span><span>CNC302</span><span>2 Credits</span></div>
          <div class="instructor">
            <span class="avatar-sm" aria-hidden="true">RM</span>
            <p>Pn. Rozitawati Binti Muhammad</p>
          </div>
          <div class="course-stats"><span>11 Materials</span><span>4 Assignments</span><span>3 Due This Week</span></div>
          <div class="progress"><span style="--w:62%"></span></div>
          <small>62% completed</small>
          <a href="course.php?tab=overview" class="open-btn">Open Course</a>
        </article>
      </section>
    </main>
  </div>

  <script src="/assets/js/semester.js"></script>
</body>

</html>
