<?php
session_start();

// Auth check – must be logged in as applicant
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'applicant') {
    header("Location: ../index.php");
    exit();
}

// Get user info from session
$first_name = htmlspecialchars($_SESSION['first_name'] ?? '');
$last_name  = htmlspecialchars($_SESSION['last_name'] ?? '');
$full_name  = trim($first_name . ' ' . $last_name);
$initials   = strtoupper(substr($first_name, 0, 1) . substr($last_name, 0, 1));

// Placeholder stats (replace with real DB queries later)
$job_matches       = 0;
$applications_sent = 0;
$interviews        = 0;
$jobs_hired        = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Tyche</title>
    <link rel="stylesheet" href="applicant_dashboard.css">
    <!-- Optional: Add Font Awesome for icons (if you want to use them) -->
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> -->
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <h2>Tyche</h2>
        <p>Career Portal</p>
    </div>

    <nav class="sidebar-nav">
        <!-- Main menu -->
        <ul class="main-menu">
            <li><a href="#" class="active">
                <!-- You can replace the spans with <i> tags if using Font Awesome -->
                <span>🏠</span> Dashboard
            </a></li>
            <li><a href="myprofile.php">
                <span>👤</span> My Profile
            </a></li>
            <li><a href="#">
                <span>🔍</span> Job Search
            </a></li>
            <li><a href="#">
                <span>📋</span> My Applications
            </a></li>
        </ul>

        <!-- Logout at bottom -->
        <ul class="logout-menu">
            <li><a href="../logout.php">
                <span>🚪</span> Logout
            </a></li>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <div class="user-pill">
            <div class="user-avatar"><?php echo $initials; ?></div>
            <span><?php echo $full_name; ?></span>
        </div>
    </div>
</aside>

<!-- MAIN CONTENT -->
<main class="main-content">
    <div class="topbar">
        <div>
            <h1>Welcome back, <?php echo $first_name; ?></h1>
            <p class="topbar-sub">Overview of your job search activity.</p>
        </div>
        <div class="topbar-actions">
            <div class="icon-btn">🔔</div>
            <div class="icon-btn">⚙</div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="cards">
        <div class="card">
            <div class="card-label">Job Matches</div>
            <div class="card-value"><?php echo $job_matches; ?></div>
            <div class="card-sub">New this week</div>
        </div>
        <div class="card">
            <div class="card-label">Applications Sent</div>
            <div class="card-value"><?php echo $applications_sent; ?></div>
            <div class="card-sub">2 pending review</div>
        </div>
        <div class="card">
            <div class="card-label">Interviews</div>
            <div class="card-value"><?php echo $interviews; ?></div>
            <div class="card-sub">1 upcoming</div>
        </div>
        <div class="card">
            <div class="card-label">Jobs Hired</div>
            <div class="card-value"><?php echo $jobs_hired; ?></div>
            <div class="card-sub">Congratulations!</div>
        </div>
    </div>

    <!-- Lower Section -->
    <div class="lower">
        <div class="panel">
            <div class="panel-title"><span></span> Getting Started</div>
            <div class="step-item">Complete your profile</div>
            <div class="step-item">Search for jobs</div>
            <div class="step-item">Send applications</div>
            <div class="step-item">Track your progress</div>
        </div>

        <div class="panel">
            <div class="panel-title"><span></span> Career Tips</div>
            <div class="tip-item">Tailor your resume to each job.</div>
            <div class="tip-item">Apply early for better visibility.</div>
            <div class="tip-item">Follow up after interviews.</div>
        </div>
    </div>
</main>

</body>
</html>