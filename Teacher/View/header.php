<?php
if (!isset($page)) exit();

function initials($name)
{
    $parts = preg_split('/\s+/', trim($name));
    $letters = mb_substr($parts[0], 0, 1);
    if (count($parts) > 1) {
        $letters .= mb_substr(end($parts), 0, 1);
    }
    return htmlspecialchars(mb_strtoupper($letters));
}

$titles = ["dashboard" => "Dashboard", "students" => "My Students",
           "attendance" => "Attendance", "exam-marks" => "Exam & Marks"];
$icons = ["dashboard" => "table-cells-large", "students" => "user",
          "attendance" => "calendar-check", "exam-marks" => "file-lines"];
$name = $_SESSION["full_name"];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titles[$page]) ?> | EduTrack Teacher</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="<?= $page ?>.css">
  <link rel="stylesheet" href="teacher.css?v=3">
  <script src="teacher.js?v=3" defer></script>
  <script src="<?= $page ?>.js?v=3" defer></script>
</head>
<body>
  <div class="app">
    <aside class="sidebar">
      <div>
        <a class="brand" href="dashboard.php">
          <div class="brand-logo"><i class="fa-solid fa-book-open" aria-hidden="true"></i></div>
          <div><strong>EduTrack</strong><span>Teacher Portal</span></div>
        </a>
        <nav class="nav" aria-label="Teacher pages">
          <h5>MENU</h5>
          <?php foreach ($titles as $key => $title) { ?>
            <a href="<?= $key ?>.php" <?= $page === $key ? 'class="active" aria-current="page"' : '' ?>>
              <i class="fa-solid fa-<?= $icons[$key] ?>" aria-hidden="true"></i><?= htmlspecialchars($title) ?>
            </a>
          <?php } ?>
        </nav>
      </div>
      <form method="post" action="../Controller/LogoutController.php">
        <button class="logout-btn" type="submit"><i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i>Sign out</button>
      </form>
    </aside>
    <main class="main">
      <header class="topbar">
        <div class="crumb"><span>Teacher Portal</span><b>/</b><strong><?= htmlspecialchars($titles[$page]) ?></strong></div>
        <div class="user">
          <div class="avatar"><?= initials($name) ?></div>
          <div class="user-text"><strong><?= htmlspecialchars($name) ?></strong><span>Teacher</span></div>
        </div>
      </header>
      <div class="content">
        <div id="teacherMessage" role="status" hidden></div>
