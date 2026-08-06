<?php
$activePage = 'settings';
$pageTitle = 'Settings';
$searchPlaceholder = 'Search account settings...';
$studentName = 'Banin';
$studentRole = 'Student';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DAMS | Settings</title>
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
                    <p class="eyebrow">Account</p>
                    <h3>Student Settings</h3>
                    <p>Manage profile details, notification preferences, and basic account settings.</p>
                </div>
                <a href="dashboard.php" class="page-action">Back to Dashboard</a>
            </section>

            <section class="settings-grid">
                <form class="card settings-card">
                    <h4>Profile Information</h4>
                    <div class="profile-preview">
                        <span class="profile-preview-avatar" aria-hidden="true">BN</span>
                        <div>
                            <strong>Banin</strong>
                            <p>Student profile picture</p>
                        </div>
                    </div>
                    <label>
                        <span>Full Name</span>
                        <input type="text" value="Banin">
                    </label>
                    <label>
                        <span>Email</span>
                        <input type="email" value="banin@dipa.edu.my">
                    </label>
                    <label>
                        <span>Student ID</span>
                        <input type="text" value="23225179">
                    </label>
                    <button type="button">Save Changes</button>
                </form>

                <div class="card settings-card">
                    <h4>Notifications</h4>
                    <label class="toggle-row">
                        <span>Assignment reminders</span>
                        <input type="checkbox" checked>
                    </label>
                    <label class="toggle-row">
                        <span>Course announcements</span>
                        <input type="checkbox" checked>
                    </label>
                    <label class="toggle-row">
                        <span>Weekly progress summary</span>
                        <input type="checkbox">
                    </label>
                </div>
            </section>
        </main>
    </div>

    <script src="/assets/js/dashboard.js"></script>
</body>

</html>
