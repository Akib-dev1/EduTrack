<?php
if (!isset($page)) {
    exit();
}
$titles = [
    "dashboard" => "Dashboard",
    "fee-collection" => "Fee Collection",
    "payment-history" => "Payment History",
    "due-fees" => "Due Fees"
];
$icons = ["dashboard" => "table-cells-large", "fee-collection" => "user-group",
          "payment-history" => "file-lines", "due-fees" => "clock"];
$styles = ["dashboard" => "style", "fee-collection" => "style1",
           "payment-history" => "style2", "due-fees" => "style3"];
$name = $_SESSION["full_name"];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Accountant | <?= $titles[$page] ?></title>
  <link rel="stylesheet" href="<?= $styles[$page] ?>.css">
  <link rel="stylesheet" href="accountant.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;500;600&display=swap">
  <script src="js/accountant-common.js?v=3" defer></script>
</head>
<body class="full-site">
  <nav id="sidebar">
    <div class="sidebar-top">
      <div class="logo-box">
        <div class="logo"><i class="fa-solid fa-layer-group"></i></div>
        <div class="logo-text"><h4>EduTrack</h4><p>Finance Portal</p></div>
      </div>
      <div class="nav-links">
        <h4>Menu</h4>
        <?php foreach ($titles as $key => $title) { ?>
          <div class="links <?= $page === $key ? "active" : "" ?>">
            <a href="<?= $key ?>.php" <?= $page === $key ? 'aria-current="page"' : '' ?>>
              <i class="fa-solid fa-<?= $icons[$key] ?>"></i><?= $title ?>
            </a>
          </div>
        <?php } ?>
      </div>
    </div>
    <form class="sidebar-bottom" method="post" action="../Controller/LogoutController.php">
      <button type="submit"><i class="fa-solid fa-arrow-right-from-bracket"></i>Sign out</button>
    </form>
  </nav>
  <main class="main-content">
    <header>
      <h4>Finance / <span><?= $titles[$page] ?></span></h4>
      <div class="user-box">
        <div class="user-logo"><?= htmlspecialchars(mb_substr($name, 0, 1)) ?></div>
        <div class="user-text"><h4><?= htmlspecialchars($name) ?></h4><p>Accountant</p></div>
      </div>
    </header>
    <div class="content">
      <p id="load-error" role="alert" class="message error"></p>
