<?php
$page = "attendance";
require __DIR__ . "/Controller/TeacherController.php";
require __DIR__ . "/View/header.php";
?>
<div class="page-head">
  <div><h1>Attendance</h1><p>Record attendance or correct an earlier class.</p></div>
</div>
<form class="card panel" method="get" id="loadForm">
  <div class="panel-head"><h2>Load Attendance Roster</h2></div>
  <div class="form-grid">
    <div class="field">
      <label for="attBatch">SELECT BATCH</label>
      <select name="batch" id="attBatch"><option value="">Select batch</option></select>
    </div>
    <div class="field">
      <label for="classDate">CLASS DATE</label>
      <input type="date" name="date" id="classDate" value="<?= $today ?>" max="<?= $today ?>" required>
    </div>
    <button class="primary" type="submit" id="refreshData">Load Students</button>
  </div>
</form>
  <form method="post" action="attendance.php" class="card panel save-form" id="attendancePanel" hidden>
    <input type="hidden" name="token" value="<?= $token ?>">
    <input type="hidden" name="action" value="attendance">
    <input type="hidden" name="batch" value="">
    <input type="hidden" name="date" value="">
    <div class="panel-head">
      <div>
        <h2 id="attendanceTitle"></h2>
        <p id="schedule"></p>
      </div>
      <button class="secondary" type="button" id="markAll">Mark all present</button>
    </div>
    <div class="table-wrap">
      <table class="data-table attendance-list">
        <thead><tr><th>Student ID</th><th>Student Name</th><th>Attendance Status</th></tr></thead>
        <tbody id="attendanceRows"></tbody>
      </table>
    </div>
    <div class="save-row">
      <span class="progress" id="attProgress" aria-live="polite"></span>
      <div>
        <button class="secondary" type="reset">Reset</button>
        <button class="primary" type="submit">Save Attendance</button>
      </div>
    </div>
    <p class="error-box" role="alert"></p>
  </form>
<p id="attendanceEmpty" class="empty">Loading batches…</p>
<template id="studentRow">
  <tr>
    <?php require __DIR__ . "/View/student.php"; ?>
    <td>
      <div class="attendance-control">
        <label><input type="radio" value="present" required><span class="present">Present</span></label>
        <label><input type="radio" value="absent" required><span class="absent">Absent</span></label>
      </div>
    </td>
  </tr>
</template>
<?php require __DIR__ . "/View/footer.php"; ?>
