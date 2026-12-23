<?php
$page = "dashboard";
require __DIR__ . "/Controller/TeacherController.php";
require __DIR__ . "/View/header.php";
?>
<div class="page-head">
  <div>
    <h1>Welcome, <?= htmlspecialchars($name) ?></h1>
    <p>Your assigned batches and weekly schedule for <?= date("F Y") ?>.</p>
  </div>
  <button type="button" id="refreshData" class="secondary">Refresh</button>
</div>
<div class="stats">
  <div class="card stat">
    <div class="stat-top">ASSIGNED BATCHES <span class="stat-icon"><i class="fa-solid fa-briefcase"></i></span></div>
    <div class="stat-value">—</div>
    <div class="stat-foot">Active batches</div>
  </div>
  <div class="card stat">
    <div class="stat-top">TOTAL STUDENTS <span class="stat-icon"><i class="fa-solid fa-users"></i></span></div>
    <div class="stat-value">—</div>
    <div class="stat-foot">Distinct students in active batches</div>
  </div>
  <div class="card stat">
    <div class="stat-top">CLASSES THIS WEEK <span class="stat-icon"><i class="fa-regular fa-calendar"></i></span></div>
    <div class="stat-value">—</div>
    <div class="stat-foot">Weekly sessions in active batches</div>
  </div>
</div>

<div class="section-title">
  <h2>My Batches</h2>
  <div class="tools">
    <div class="search">
      <i class="fa-solid fa-magnifying-glass"></i>
      <input id="batchSearch" type="search" placeholder="Search batch or course" aria-label="Search batch or course">
    </div>
    <select id="batchStatus" class="filter" aria-label="Batch status">
      <option value="">All statuses</option>
      <option value="active">Active</option>
      <option value="upcoming">Upcoming</option>
      <option value="inactive">Inactive</option>
    </select>
  </div>
</div>
<div class="batch-grid" id="batchGrid"></div>
<p class="empty" id="noBatches" hidden></p>
<template id="batchCard">
  <article class="card batch-card">
    <div class="tag-row">
      <span class="tag"></span>
      <span class="status"></span>
    </div>
    <h3></h3>
    <div class="details">
      <span><i class="fa-regular fa-clock"></i><span class="schedule"></span></span>
      <span class="room"><i class="fa-solid fa-location-dot"></i></span>
      <a class="enrolled"><i class="fa-regular fa-user"></i></a>
    </div>
    <div class="card-actions">
      <a class="primary">Take Attendance</a>
      <a class="secondary">Enter Marks</a>
    </div>
  </article>
</template>
<?php require __DIR__ . "/View/footer.php"; ?>
