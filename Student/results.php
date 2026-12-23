<?php
$page = "results";
require_once __DIR__ . "/Controller/StudentController.php";
require __DIR__ . "/View/header.php";
?>

<div class="welcome-row">
  <div>
    <h1>My Results</h1>
    <p>Review exam scores for your enrolled batches.</p>
  </div>
  <div class="filters"><button type="button" id="refresh-data">Refresh</button></div>
</div>

<section class="panel">
  <div class="panel-heading">
    <div>
      <h2>Exam Results</h2>
      <p>Percentages use your obtained marks and the total marks for each exam.</p>
    </div>
    <div class="filters">
      <label for="results-batch">Batch
        <select id="results-batch">
          <option value="all">All batches</option>
        </select>
      </label>
      <button id="reset-results" type="button">Reset</button>
    </div>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>EXAM TITLE</th><th>BATCH NAME</th><th>EXAM DATE</th><th>OBTAINED / TOTAL</th><th>PERCENTAGE</th></tr>
      </thead>
      <tbody id="results-table"></tbody>
    </table>
    <p class="empty" id="results-empty" role="status">Loading results…</p>
  </div>
</section>

<?php require __DIR__ . "/View/footer.php"; ?>
