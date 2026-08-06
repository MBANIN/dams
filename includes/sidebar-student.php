<?php
$activePage = $activePage ?? '';

$studentNavItems = [
    'dashboard' => ['label' => 'Dashboard', 'href' => '/student/dashboard.php'],
    'semesters' => ['label' => 'Semesters', 'href' => '/student/semesters.php'],
    'schedule' => ['label' => 'Schedule', 'href' => '/student/schedule.php'],
    'announcements' => ['label' => 'Announcements', 'href' => '/student/announcements.php'],
    'settings' => ['label' => 'Settings', 'href' => '/student/settings.php'],
];
?>

<aside class="sidebar">
    <div class="brand">
        <div class="brand-logo">D</div>
        <div>
            <h1>DAMS</h1>
            <p>DIPA Academic</p>
        </div>
    </div>

    <nav>
        <ul class="nav-list">
            <?php foreach ($studentNavItems as $key => $item): ?>
                <li class="nav-item <?= $activePage === $key ? 'active' : '' ?>">
                    <a href="<?= htmlspecialchars($item['href']) ?>">
                        <?= htmlspecialchars($item['label']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
            <li class="nav-item logout">
                <a href="/index.php">Logout</a>
            </li>
        </ul>
    </nav>
</aside>
