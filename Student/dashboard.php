<?php
$page = "dashboard";
require_once __DIR__ . "/Controller/StudentController.php";
require __DIR__ . "/View/header.php";
?>

<div class="welcome-row">
  <div>
    <h1>Welcome, <span id="first-name"><?= htmlspecialchars($firstName) ?></span></h1>
    <p>Here is your overview for this month.</p>
  </div>
  <div class="filters"><button type="button" id="refresh-data">Refresh</button></div>
</div>

<section class="panel profile" aria-labelledby="profile-title">
  <div class="panel-heading">
    <h2 id="profile-title"><span>♙</span> STUDENT PROFILE</h2>
    <span class="status status-active">● Active Student</span>
  </div>
  <dl>
    <div><dt>STUDENT ID</dt><dd id="student-code"><?= $studentCode ?></dd></div>
    <div><dt>FULL NAME</dt><dd id="full-name"><?= htmlspecialchars($profile["full_name"]) ?></dd></div>
    <div><dt>USERNAME</dt><dd id="username"><?= htmlspecialchars($profile["username"]) ?></dd></div>
    <div><dt>CONTACT PHONE</dt><dd id="phone"><?= htmlspecialchars($profile["phone"]) ?></dd></div>
    <div id="campus" hidden><dt>CAMPUS</dt><dd></dd></div>
  </dl>
</section>

<section class="fee-section">
  <div class="section-heading">
    <div>
      <h2>Fee Summary, <span class="current-month"><?= date("F Y") ?></span></h2>
      <p>Monthly billing breakdown and outstanding balance.</p>
    </div>
    <span>Currency BDT (৳)</span>
  </div>
  <div class="cards">
    <article class="card">
      <div class="card-label"><span>EXPECTED FEES</span><b class="card-icon">৳</b></div>
      <strong id="total-expected">—</strong>
      <div class="card-foot" id="batch-count"></div>
    </article>
    <article class="card paid-card">
      <div class="card-label"><span>PAID FOR THIS MONTH</span><b class="card-icon">✓</b></div>
      <strong id="total-paid">—</strong>
      <div class="card-foot green-text">Payments credited to <span class="current-month"><?= date("F Y") ?></span></div>
    </article>
    <article class="card due-card">
      <div class="card-label"><span>REMAINING BALANCE</span><b class="card-icon">৳</b></div>
      <strong id="total-due">—</strong>
      <div class="card-foot" id="unpaid-count"></div>
    </article>
  </div>
</section>

<section class="panel" aria-labelledby="fee-breakdown-title">
  <div class="panel-heading">
    <div><h2 id="fee-breakdown-title">Fee Breakdown</h2><p>Batch charges for the current billing month.</p></div>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>BATCH NAME</th><th>EXPECTED FEE</th><th>PAID</th><th>REMAINING</th><th>STATUS</th></tr>
      </thead>
      <tbody id="fees"></tbody>
    </table>
  </div>
</section>

<section class="panel" aria-labelledby="batches-title">
  <div class="panel-heading">
    <div><h2 id="batches-title">My Active Batches (<span id="active-count">—</span>)</h2><p>Teachers and schedules for your current batches.</p></div>
    <a class="view-courses" href="courses.php">View all courses →</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>BATCH NAME</th><th>COURSE / SUBJECT</th><th>FACULTY INSTRUCTOR</th><th>ASSIGNED SCHEDULE</th><th>STATUS</th></tr>
      </thead>
      <tbody id="active-batches"></tbody>
    </table>
  </div>
</section>

<template id="fee-row">
  <tr>
    <td><strong></strong></td><td></td><td class="money-paid"></td><td></td>
    <td><span class="status"></span></td>
  </tr>
</template>
<template id="batch-row">
  <tr>
    <td><strong></strong></td><td></td><td></td><td></td>
    <td><span class="status"></span></td>
  </tr>
</template>

<?php require __DIR__ . "/View/footer.php"; ?>
