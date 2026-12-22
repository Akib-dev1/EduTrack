<?php
if (!isset($profile)) {
    http_response_code(404);
    exit();
}

$names = preg_split('/\s+/', trim($profile["full_name"]));
$firstName = $names[0];
$initials = mb_substr($firstName, 0, 1);
if (count($names) > 1) {
    $initials .= mb_substr(end($names), 0, 1);
}
$studentCode = "STU-" . $profile["id"];
$pages = [
    "dashboard" => "Dashboard",
    "courses" => "My Courses",
    "attendance" => "My Attendance",
    "results" => "My Results"
];
$icons = ["dashboard" => "⌂", "courses" => "▤", "attendance" => "◷", "results" => "▧"];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $pages[$page] ?> | EduTrack Student</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/student.css?v=3">
  <script src="assets/js/student.js?v=3" defer></script>
  <script src="assets/js/<?= $page === "results" ? "exam-results" : $page ?>.js?v=3" defer></script>
</head>
<body class="<?= $page ?>-page">
  <div class="layout">
    <aside class="sidebar">
      <a class="brand" href="dashboard.php"><span class="brand-mark">E</span><span>EduTrack<small>Student Portal</small></span></a>
      <p class="nav-title">MENU</p>
      <nav aria-label="Student pages">
        <?php foreach ($pages as $name => $title) { ?>
          <a href="<?= $name ?>.php" <?= $page === $name ? 'class="active" aria-current="page"' : '' ?>>
            <span class="nav-icon" aria-hidden="true"><?= $icons[$name] ?></span><?= $title ?>
          </a>
        <?php } ?>
      </nav>
      <form class="logout" method="POST" action="../Controller/LogoutController.php">
        <button class="sign-out" type="submit"><span class="nav-icon" aria-hidden="true">↪</span>Sign out</button>
      </form>
    </aside>
    <div class="content">
      <header class="topbar">
        <p class="breadcrumb">Student Portal <span>/</span> <strong><?= $pages[$page] ?></strong></p>
        <div class="account">
          <span class="notice-dot" aria-hidden="true"></span>
          <span class="avatar" aria-hidden="true"><?= htmlspecialchars(mb_strtoupper($initials)) ?></span>
          <span class="account-name">
            <strong><?= htmlspecialchars($profile["full_name"]) ?></strong>
            <small><?= $studentCode ?></small>
          </span>
        </div>
      </header>
      <main>
        <p id="student-error" role="alert" hidden></p>
