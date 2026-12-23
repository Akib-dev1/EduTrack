<?php
$page = "attendance";
require_once __DIR__ . "/Controller/StudentController.php";
require __DIR__ . "/View/header.php";
?>

<div class="welcome-row">
  <div>
    <h1>My Attendance</h1>
    <p>Check your recorded attendance by batch and month.</p>
  </div>
  <div class="filters"><button type="button" id="refresh-data">Refresh</button></div>
</div>

<section class="panel">
  <div class="panel-heading">
    <div>
      <h2>Attendance Summary</h2>
      <p>Totals include only recorded classes for the selected month and batch.</p>
    </div>
    <div class="filters">
      <label for="attendance-batch">Batch
        <select id="attendance-batch">
          <option value="all">All batches</option>
        </select>
      </label>
      <label for="attendance-month">Month
        <input id="attendance-month" type="month" value="<?= substr($currentMonth, 0, 7) ?>"
          min="1000-01" max="9999-12" required>
      </label>
      <button type="button" id="reset-attendance">Reset</button>
    </div>
  </div>
  <div class="cards attendance-cards">
    <article class="card">
      <div class="card-label">RECORDED CLASSES</div><strong id="recorded">--</strong>
    </article>
    <article class="card paid-card">
      <div class="card-label">PRESENT</div><strong id="present">--</strong>
    </article>
    <article class="card due-card">
      <div class="card-label">ABSENT</div><strong id="absent">--</strong>
    </article>
    <article class="card">
      <div class="card-label">ATTENDANCE RATE</div><strong id="attendance-rate">--</strong>
    </article>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>CLASS DATE</th><th>BATCH NAME</th><th>STATUS</th></tr>
      </thead>
      <tbody id="attendance-table"></tbody>
    </table>
    <p id="attendance-message" class="empty" role="status">Loading attendance…</p>
    <template id="attendance-row">
      <tr>
        <td class="class-date"></td>
        <td class="batch-name"></td>
        <td><span class="status"></span></td>
      </tr>
    </template>
  </div>
</section>

<?php require __DIR__ . "/View/footer.php"; ?>
