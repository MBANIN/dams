<?php
$pageTitle = $pageTitle ?? 'Dashboard';
$searchPlaceholder = $searchPlaceholder ?? 'Search subjects, modules, or assignments...';
$studentName = $studentName ?? 'Banin';
$studentRole = $studentRole ?? 'Student';
?>

<header class="top-header card">
    <h2><?= htmlspecialchars($pageTitle) ?></h2>

    <div class="header-actions">
        <label class="search-box">
            <input type="search" placeholder="<?= htmlspecialchars($searchPlaceholder) ?>" />
        </label>

        <button class="icon-btn notification-btn" aria-label="Notifications">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M18 16v-5a6 6 0 0 0-12 0v5l-2 2h16l-2-2Z"></path>
                <path d="M10 20a2 2 0 0 0 4 0"></path>
            </svg>
        </button>

        <div class="profile-menu">
            <button id="profileToggle" class="profile-btn" aria-haspopup="true" aria-expanded="false">
                <span class="profile-avatar" aria-hidden="true">BN</span>
                <div>
                    <strong><?= htmlspecialchars($studentName) ?></strong>
                    <small><?= htmlspecialchars($studentRole) ?></small>
                </div>
                <span>v</span>
            </button>
            <ul id="profileDropdown" class="dropdown" hidden>
                <li><a href="/student/settings.php">My Profile</a></li>
                <li><a href="/student/settings.php">Account Settings</a></li>
                <li><a href="/index.php">Sign Out</a></li>
            </ul>
        </div>
    </div>
</header>
