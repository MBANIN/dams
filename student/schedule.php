<?php
$activePage = 'schedule';
$pageTitle = 'Schedule';
$searchPlaceholder = 'Search class, venue, or lecturer...';
$studentName = 'Banin';
$studentRole = 'Student';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DAMS | Schedule</title>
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
                    <p class="eyebrow">Semester 3</p>
                    <h3>Weekly Class Schedule</h3>
                    <p>Review your class timetable, venues, and lecturer details for the current week.</p>
                </div>
                <a href="semesters.php" class="page-action">View Semesters</a>
            </section>

            <section class="schedule-layout">
                <div class="card table-card">
                    <div class="section-title-row">
                        <h3>This Week</h3>
                        <span class="month">15 - 19 Sept 2026</span>
                    </div>

                    <table class="clean-table">
                        <thead>
                            <tr>
                                <th>Day</th>
                                <th>Time</th>
                                <th>Course</th>
                                <th>Venue</th>
                                <th>Lecturer</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Monday</td>
                                <td>9:00 AM - 11:00 AM</td>
                                <td>Web Mobile Application Prototype</td>
                                <td>Makmal Mobile Application</td>
                                <td>En. Mohd Khairulnizam Bin Mohd Salleh</td>
                            </tr>
                            <tr>
                                <td>Tuesday</td>
                                <td>10:00 AM - 12:00 PM</td>
                                <td>Web Mobile Application Mock-Up Design</td>
                                <td>Makmal Komputer 1</td>
                                <td>Ts. Sheikh Ezamuddin Bin Sheikh Mohd Mustaffa</td>
                            </tr>
                            <tr>
                                <td>Wednesday</td>
                                <td>2:00 PM - 4:00 PM</td>
                                <td>Mobile Application Design</td>
                                <td>Bilik Kuliah 2 / Makmal Mobile Application</td>
                                <td>YM Tengku Muzlina Hanim Binti Tengku Semara</td>
                            </tr>
                            <tr>
                                <td>Thursday</td>
                                <td>8:30 AM - 10:30 AM</td>
                                <td>Mobile Application Mock-Up Design</td>
                                <td>Makmal Mobile Application</td>
                                <td>Tc. Rosnidaini Binti Shudin</td>
                            </tr>
                            <tr>
                                <td>Friday</td>
                                <td>10:30 AM - 12:30 PM</td>
                                <td>NCS Core Ability Level 3</td>
                                <td>Bilik Kuliah 2</td>
                                <td>Pn. Rozitawati Binti Muhammad</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <aside class="side-stack">
                    <article class="card mini-card">
                        <h4>Next Class</h4>
                        <strong>Web Mobile Application Prototype</strong>
                        <p>Monday, 9:00 AM at Makmal Mobile Application</p>
                    </article>
                    <article class="card mini-card">
                        <h4>Today</h4>
                        <strong>2 Classes</strong>
                        <p>Web Mobile Application Mock-Up Design and Mobile Application Design.</p>
                    </article>
                </aside>
            </section>
        </main>
    </div>

    <script src="/assets/js/dashboard.js"></script>
</body>

</html>
