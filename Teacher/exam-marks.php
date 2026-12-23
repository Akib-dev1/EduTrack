<?php
$page = "exam-marks";
require __DIR__ . "/Controller/TeacherController.php";
require __DIR__ . "/View/header.php";
?>
<div class="page-head">
  <div><h1>Exam &amp; Marks</h1><p>Create exams and enter or correct student marks.</p></div>
  <button type="button" id="refreshData" class="secondary">Refresh</button>
</div>
<form class="card panel form-grid" id="examFilters" method="get">
  <div class="field">
    <label for="examBatch">SELECT BATCH</label>
    <select name="batch" id="examBatch"><option value="">Select batch</option></select>
  </div>
  <div class="field">
    <label for="examSelect">SELECT EXAM</label>
    <select name="exam" id="examSelect" disabled><option value="">Select exam</option></select>
  </div>
  <button class="primary" type="button" id="newExam" disabled>+ Create New Exam</button>
</form>

  <form class="card panel save-form" id="marksPanel" hidden method="post" action="exam-marks.php">
    <input type="hidden" name="action" value="marks">
    <input type="hidden" name="batch" value="">
    <input type="hidden" name="exam" value="">
    <input type="hidden" name="token" value="<?= $token ?>">
    <input type="hidden" name="clear" value="">
    <div class="panel-head">
      <div>
        <h2 id="examTitle"></h2>
        <p>Leave a score blank for “Not entered”. Enter 0 for a zero score.</p>
      </div>
      <a class="secondary" id="exportMarks">Export saved marks (CSV)</a>
    </div>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Student ID</th><th>Student Name</th><th>Obtained Marks</th><th>Percentage</th></tr></thead>
        <tbody id="marksRows"></tbody>
      </table>
    </div>
    <div class="save-row">
      <span class="progress" id="marksProgress" aria-live="polite"></span>
      <button class="primary" type="submit">Save Marks</button>
    </div>
    <p class="error-box" role="alert"></p>
  </form>
<div class="empty" id="marksEmpty">Loading batches…</div>
<template id="studentRow">
  <tr>
    <?php require __DIR__ . "/View/student.php"; ?>
    <td><input class="mark-input" type="number" min="0" step="1" placeholder="Not entered"></td>
    <td class="percentage"></td>
  </tr>
</template>

<dialog class="modal-box" id="examModal" aria-labelledby="modalTitle">
  <div class="modal-head">
    <h2 id="modalTitle">Create New Exam</h2>
    <button id="closeExam" type="button" aria-label="Close">&times;</button>
  </div>
  <form class="save-form" method="post" action="exam-marks.php" id="examForm">
    <input type="hidden" name="action" value="create">
    <input type="hidden" name="token" value="<?= $token ?>">
    <div class="field">
      <label for="newBatch">BATCH</label>
      <select id="newBatch" name="batch" required><option value="">Select batch</option></select>
    </div>
    <div class="field">
      <label for="newExamTitle">EXAM TITLE</label>
      <input id="newExamTitle" name="title" minlength="3" maxlength="150" placeholder="Chapter 2 Test" required>
    </div>
    <div class="form-grid">
      <div class="field">
        <label for="newExamDate">EXAM DATE</label>
        <input id="newExamDate" name="date" type="date" value="<?= $today ?>" required>
      </div>
      <div class="field">
        <label for="newTotalMarks">TOTAL MARKS</label>
        <input id="newTotalMarks" name="total" type="number" min="1" max="1000" step="1" placeholder="50" required>
      </div>
    </div>
    <p class="error-box" role="alert"></p>
    <div class="modal-actions">
      <button type="button" class="secondary" id="cancelExam">Cancel</button>
      <button type="submit" class="primary">Save Exam</button>
    </div>
  </form>
</dialog>
<?php require __DIR__ . "/View/footer.php"; ?>
