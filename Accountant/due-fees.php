<?php
$page = "due-fees";
require __DIR__ . "/Controller/AccountantController.php";
require __DIR__ . "/View/header.php";
?>
<div class="page-top">
  <div class="page-text">
    <h3 class="heading">Due Fees</h3>
    <p>Unpaid and partially paid fees for <span class="month-name"></span></p>
  </div>
  <div class="page-actions">
    <button type="button" class="outline-button" id="refresh-data">Refresh</button>
    <?php require __DIR__ . "/View/export.php"; ?>
    <a class="dark-button" href="fee-collection.php?month=<?= $monthValue ?>">+ Collect Fee</a>
  </div>
</div>

<form class="filter-box" method="get">
  <div class="filter-field month-field">
    <label for="due-month">Billing Month</label>
    <input type="month" name="month" id="due-month" required value="<?= $monthValue ?>">
  </div>
  <div class="filter-field search-field">
    <label for="due-search">Search</label>
    <div class="filter-search">
      <i class="fa-solid fa-magnifying-glass"></i>
      <input type="search" id="due-search" name="search" value="<?= htmlspecialchars(field($_GET["search"] ?? "")) ?>"
             placeholder="Search student name, phone or batch...">
    </div>
  </div>
  <div class="filter-buttons">
    <button class="dark-button">Filter Results</button>
    <button type="button" id="clear" class="outline-button">Clear</button>
  </div>
</form>

<div class="detail-card-box">
  <div class="detail-card">
    <div class="card-title">
      <h5>Students With Dues</h5>
      <span class="icon-gray"><i class="fa-solid fa-user-group"></i></span>
    </div>
    <p id="due-student-count">—</p>
    <div class="card-note">Across <span id="batch-count">—</span> batches for <span class="month-name"></span></div>
  </div>
  <div class="detail-card">
    <div class="card-title">
      <h5>Total Outstanding</h5>
      <span class="icon-red"><i class="fa-solid fa-triangle-exclamation"></i></span>
    </div>
    <p class="red-text" id="due-total">—</p>
    <div class="card-note red-text"><span id="previous-due">—</span> outstanding from earlier months</div>
  </div>
</div>
<div class="due-box">
  <div class="table-box">
    <table class="due-table">
      <thead>
        <tr>
          <th>Student name</th><th>Contact number</th><th>Batch</th>
          <th>Expected fee</th><th>Paid amount</th><th>Remaining balance</th><th>Status</th><th>Actions</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
    <p class="empty" id="empty">Loading fees…</p>
    <template id="due-row">
      <tr>
        <td class="student-name"></td><td class="contact-text"></td><td></td>
        <td class="number-cell"></td><td class="number-cell green-text"></td>
        <td class="number-cell"></td><td><span class="status"></span></td>
        <td class="action-cell"><a class="collect-button">Collect Fee</a></td>
      </tr>
    </template>
  </div>
</div>
<script src="js/monthly.js?v=3" defer></script>
<?php require __DIR__ . "/View/footer.php"; ?>
