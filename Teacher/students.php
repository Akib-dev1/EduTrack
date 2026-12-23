<?php
$page = "students";
require __DIR__ . "/Controller/TeacherController.php";
require __DIR__ . "/View/header.php";
?>
<div class="page-head">
  <div><h1>My Students</h1><p>View current, upcoming and past enrollments in your batches.</p></div>
  <button type="button" id="refreshData" class="secondary">Refresh</button>
</div>
<div class="card panel student-filters">
  <div class="field">
    <label for="batchSelect">SELECT BATCH</label>
    <select id="batchSelect"><option value="">All assigned batches</option></select>
  </div>
  <div class="field">
    <label for="studentSearch">SEARCH STUDENTS</label>
    <input type="search" id="studentSearch" placeholder="Name, student ID or phone">
  </div>
</div>
<div class="card panel">
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Student ID</th><th>Name</th><th>Phone</th><th>Batch</th>
          <th>Enrollment Start</th><th>Enrollment End</th><th>Status</th>
        </tr>
      </thead>
      <tbody id="studentRows"></tbody>
    </table>
  </div>
  <div class="pagination">
    <span id="resultText" aria-live="polite">Loading students…</span>
    <div class="pages" id="pages"></div>
  </div>
</div>
<template id="studentRow">
  <tr>
    <?php require __DIR__ . "/View/student.php"; ?>
    <td class="phone"></td>
    <td class="batch-name"></td>
    <td class="start"></td>
    <td class="end"></td>
    <td><span class="badge"></span></td>
  </tr>
</template>
<?php require __DIR__ . "/View/footer.php"; ?>
