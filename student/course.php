<?php
$activePage = 'semesters';
$pageTitle = 'Web Mobile Application Prototype';
$searchPlaceholder = 'Search in this course...';
$studentName = 'Banin';
$studentRole = 'Student';

$allowedTabs = ['overview', 'materials', 'assignment', 'grades'];
$activeTab = $_GET['tab'] ?? 'overview';

if (!in_array($activeTab, $allowedTabs, true)) {
    $activeTab = 'overview';
}

$tabFile = __DIR__ . '/course-tabs/' . $activeTab . '.php';

$tabs = [
    'overview' => 'Overview',
    'materials' => 'Materials',
    'assignment' => 'Assignments',
    'grades' => 'Grades',
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DAMS | Web Mobile Application Prototype</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/pages/course.css?v=20260715-3" />
</head>

<body>
    <div class="app-layout">
        <?php include __DIR__ . '/../includes/sidebar-student.php'; ?>

        <main class="main-content">
            <?php include __DIR__ . '/../includes/navbar-student.php'; ?>

            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="semesters.php">Semesters</a>
                <span>/</span>
                <a href="semester.php?semester=3">Semester 3</a>
                <span>/</span>
                <span>Web Mobile Application Prototype</span>
            </nav>

            <section class="hero card">
                <div>
                    <h2>Web Mobile Application Prototype</h2>
                    <p class="meta">IPA4152 &middot; <span class="tag">JPK</span> <span class="tag">2 Credits</span></p>
                    <p class="muted">Instructor: En. Mohd Khairulnizam Bin Mohd Salleh</p>
                </div>
                <div>
                    <p class="muted">Next Assignment</p>
                    <strong>LMS Case Study - Due in 2 days</strong>
                    <div class="progress"><span style="--w:76%"></span></div>
                    <small>76% course completion</small>
                </div>
            </section>

            <section class="tabs">
                <?php foreach ($tabs as $key => $label): ?>
                    <a class="<?= $activeTab === $key ? 'active' : '' ?>"
                        href="course.php?tab=<?= htmlspecialchars($key) ?>">
                        <?= htmlspecialchars($label) ?>
                    </a>
                <?php endforeach; ?>
            </section>

            <?php include $tabFile; ?>
        </main>
    </div>

    <script src="/assets/js/course.js"></script>
</body>

</html>