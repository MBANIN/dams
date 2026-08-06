<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Location: /student/dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DAMS | Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/pages/login.css" />
</head>

<body>
    <main class="login-page">
        <section class="login-panel">
            <div class="brand">
                <div class="brand-logo">D</div>
                <div>
                    <h1>DAMS</h1>
                    <p>DIPA Academic Management System</p>
                </div>
            </div>

            <div class="intro">
                <h2>Welcome back</h2>
                <p>Sign in to access your student dashboard, courses, assignments, and grades.</p>
            </div>

            <form class="login-form" method="post" action="index.php">
                <label>
                    <span>Email or Student ID</span>
                    <input type="text" name="login_id" placeholder="student@dipa.edu.my" required>
                </label>

                <label>
                    <span>Password</span>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </label>

                <div class="form-row">
                    <label class="remember">
                        <input type="checkbox" name="remember">
                        <span>Remember me</span>
                    </label>
                    <a href="#">Forgot password?</a>
                </div>

                <button type="submit">Sign In</button>
            </form>

            <p class="demo-note">Demo: any email and password will open the student dashboard.</p>
        </section>

        <section class="info-panel" aria-label="DAMS overview">
            <div>
                <span class="eyebrow">Student Portal</span>
                <h2>Track your semester progress in one place.</h2>
                <p>View subjects, continue learning materials, submit assignments, and monitor course grades from a single dashboard.</p>
            </div>

            <div class="preview-card">
                <div class="preview-head">
                    <strong>Semester 3</strong>
                    <span>82%</span>
                </div>
                <div class="progress"><span style="--w:82%"></span></div>
                <ul>
                    <li><span>Web Mobile Application Prototype</span><strong>76%</strong></li>
                    <li><span>Web Mobile Application Mock-Up Design</span><strong>68%</strong></li>
                    <li><span>Mobile Application Design</span><strong>84%</strong></li>
                </ul>
            </div>
        </section>
    </main>
</body>

</html>
