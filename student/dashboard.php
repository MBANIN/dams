<?php
$activePage = 'dashboard';
$pageTitle = 'Dashboard';
$searchPlaceholder = 'Search subjects, modules, or assignments...';
$studentName = 'Banin';
$studentRole = 'Student';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DAMS | DIPA Academic Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/pages/dashboard.css?v=20260715-4" />
</head>

<body>
    <div class="app-layout">
        <?php include __DIR__ . '/../includes/sidebar-student.php'; ?>

        <main class="main-wrapper">
            <?php include __DIR__ . '/../includes/navbar-student.php'; ?>

            <section class="dashboard-grid">
                <div class="left-content">
                    <section>
                        <div class="section-title-row">
                            <h3>Status Overview</h3>
                        </div>

                        <div class="stats-grid">
                            <article class="card stat-card orange">
                                <div class="stat-top">
                                    <p>Available Materials</p>
                                    <strong>24</strong>
                                </div>
                                <small>8 new materials this week</small>
                                <div class="progress-bar"><span style="width: 78%"></span></div>
                            </article>

                            <article class="card stat-card pink">
                                <div class="stat-top">
                                    <p>Active Assignments</p>
                                    <strong>7</strong>
                                </div>
                                <small>3 due within 3 days</small>
                                <div class="progress-bar"><span style="width: 55%"></span></div>
                            </article>

                            <article class="card stat-card green">
                                <div class="stat-top">
                                    <p>Submitted Tasks</p>
                                    <strong>18</strong>
                                </div>
                                <small>90% submission rate</small>
                                <div class="progress-bar"><span style="width: 90%"></span></div>
                            </article>
                        </div>
                    </section>

                    <section class="card subjects-section">
                        <div class="section-title-row">
                            <h3>Current Semester Subjects</h3>
                            <a href="semesters.php">View all</a>
                        </div>

                        <div class="subject-grid">
                            <article class="subject-card">
                                <h4>Web Mobile Application Prototype</h4>
                                <p>Lecturer: En. Mohd Khairulnizam Bin Mohd Salleh</p>
                                <div class="subject-progress">
                                    <span>Learning progress</span>
                                    <strong>72%</strong>
                                </div>
                                <div class="progress-bar"><span style="width: 72%"></span></div>
                                <button class="btn-primary" type="button" onclick="window.location.href='course.php?tab=overview'">View</button>
                            </article>

                            <article class="subject-card">
                                <h4>Web Mobile Application Mock-Up Design</h4>
                                <p>Lecturer: Ts. Sheikh Ezamuddin Bin Sheikh Mohd Mustaffa</p>
                                <div class="subject-progress">
                                    <span>Learning progress</span>
                                    <strong>58%</strong>
                                </div>
                                <div class="progress-bar"><span style="width: 58%"></span></div>
                                <button class="btn-primary" type="button" onclick="window.location.href='course.php?tab=overview'">View</button>
                            </article>

                            <article class="subject-card">
                                <h4>Mobile Application Design</h4>
                                <p>Lecturer: YM Tengku Muzlina Hanim Binti Tengku Semara</p>
                                <div class="subject-progress">
                                    <span>Learning progress</span>
                                    <strong>84%</strong>
                                </div>
                                <div class="progress-bar"><span style="width: 84%"></span></div>
                                <button class="btn-primary" type="button" onclick="window.location.href='course.php?tab=overview'">View</button>
                            </article>
                        </div>
                    </section>
                </div>

                <aside class="right-content">
                    <section class="card calendar-panel">
                        <div class="section-title-row">
                            <h3>Academic Calendar</h3>
                            <span class="month">Sept 2026</span>
                        </div>
                        <div class="calendar">
                            <div class="day-name">Mon</div>
                            <div class="day-name">Tue</div>
                            <div class="day-name">Wed</div>
                            <div class="day-name">Thu</div>
                            <div class="day-name">Fri</div>
                            <div class="day-name">Sat</div>
                            <div class="day-name">Sun</div>
                            <button class="day muted">30</button><button class="day muted">31</button><button class="day">1</button><button class="day">2</button><button class="day">3</button><button class="day">4</button><button class="day">5</button>
                            <button class="day">6</button><button class="day">7</button><button class="day">8</button><button class="day">9</button><button class="day active-day">10</button><button class="day">11</button><button class="day">12</button>
                            <button class="day">13</button><button class="day">14</button><button class="day">15</button><button class="day">16</button><button class="day">17</button><button class="day">18</button><button class="day">19</button>
                            <button class="day">20</button><button class="day">21</button><button class="day event">22</button><button class="day">23</button><button class="day event">24</button><button class="day">25</button><button class="day">26</button>
                            <button class="day">27</button><button class="day">28</button><button class="day">29</button><button class="day">30</button><button class="day muted">1</button><button class="day muted">2</button><button class="day muted">3</button>
                        </div>
                        <p class="calendar-note">Marked dates include important academic activities or assignment deadlines.</p>
                    </section>

                    <section class="card task-panel">
                        <div class="section-title-row">
                            <h3>Upcoming Assignments</h3>
                        </div>
                        <ul class="task-list">
                            <li>
                                <h4>LMS Case Study Report</h4>
                                <p>Subject: Web Mobile Application Prototype</p>
                                <time>Due: 22 Sept 2026</time>
                            </li>
                            <li>
                                <h4>Academic System ERD</h4>
                                <p>Subject: Web Mobile Application Mock-Up Design</p>
                                <time>Due: 25 Sept 2026</time>
                            </li>
                            <li>
                                <h4>Mobile Dashboard Prototype</h4>
                                <p>Subject: Mobile Application Design</p>
                                <time>Due: 28 Sept 2026</time>
                            </li>
                        </ul>
                    </section>
                </aside>
            </section>
        </main>
    </div>

    <script src="/assets/js/dashboard.js"></script>
</body>

</html>
