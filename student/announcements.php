<?php
$activePage = 'announcements';
$pageTitle = 'Announcements';
$searchPlaceholder = 'Search announcements...';
$studentName = 'Banin';
$studentRole = 'Student';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DAMS | Announcements</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/pages/dashboard.css?v=20260715-3" />
    <link rel="stylesheet" href="/assets/css/pages/student-pages.css?v=20260715-3" />
</head>

<body>
    <div class="app-layout">
        <?php include __DIR__ . '/../includes/sidebar-student.php'; ?>

        <main class="main-wrapper">
            <?php include __DIR__ . '/../includes/navbar-student.php'; ?>

            <section class="page-intro card">
                <div>
                    <p class="eyebrow">Student Updates</p>
                    <h3>Latest Announcements</h3>
                    <p>Stay informed about course changes, academic reminders, and important deadlines.</p>
                </div>
                <a href="dashboard.php" class="page-action">Back to Dashboard</a>
            </section>

            <section class="announcement-list">
                <article class="card announcement-card important">
                    <span class="status-pill">Important</span>
                    <h4>Quiz has been moved to Friday</h4>
                    <p>The Web Mobile Application Prototype quiz will now take place on Friday at 10:00 AM in Makmal Mobile Application.</p>
                    <small>Posted by En. Mohd Khairulnizam Bin Mohd Salleh - 2 hours ago</small>
                </article>

                <article class="card announcement-card">
                    <span class="status-pill">Reminder</span>
                    <h4>Assignment submission closes at 11:59 PM</h4>
                    <p>Please submit your LMS Case Study before the deadline. Late submissions will be marked separately.</p>
                    <small>Posted by Academic Office - Yesterday</small>
                </article>

                <article class="card announcement-card">
                    <span class="status-pill">Course</span>
                    <h4>New CSS Flexbox material uploaded</h4>
                    <p>Week 3 notes and practice exercise are now available under Web Mobile Application Prototype materials.</p>
                    <small>Posted by Course Coordinator - 2 days ago</small>
                </article>
            </section>
        </main>
    </div>

    <script src="/assets/js/dashboard.js"></script>
</body>

</html>
