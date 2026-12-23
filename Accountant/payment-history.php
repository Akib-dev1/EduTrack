<?php
$page = "payment-history";
require __DIR__ . "/Controller/AccountantController.php";
require __DIR__ . "/View/header.php";
?>
<div class="page-top">
  <div class="page-text">
    <h3 class="heading">Payment History</h3>
    <p>Each receipt shows the current payment status for its billing month.</p>
  </div>
  <div class="page-actions">
    <button type="button" class="outline-button" id="refresh-data">Refresh</button>
    <?php require __DIR__ . "/View/export.php"; ?>
    <a class="dark-button" href="fee-collection.php">+ Collect Fee</a>
  </div>
</div>

<div class="filter-box">
  <form class="filter-form" method="get">
    <div class="filter-group">
      <label for="student-filter">Student</label>
      <select id="student-filter" name="student">
        <option value="">All Students</option>
      </select>
    </div>
    <div class="filter-group">
      <label for="month-filter">Billing Month</label>
      <select id="month-filter" name="billing">
        <option value="">All Months</option>
      </select>
    </div>
    <div class="filter-group">
      <label for="batch-filter">Batch</label>
      <select id="batch-filter" name="batch">
        <option value="">All Batches</option>
      </select>
    </div>
    <div class="filter-buttons">
      <button type="submit" class="dark-button">Filter Results</button>
      <button type="button" id="clear" class="outline-button">Clear</button>
    </div>
  </form>
</div>
<p class="message success" role="status"></p>
<div class="payment-box">
  <?php require __DIR__ . "/View/payments.php"; ?>
</div>

<dialog class="modal-box" id="editModal" aria-labelledby="edit-title">
  <h2 id="edit-title">Edit Payment</h2>
  <p id="edit-info"></p>
  <form id="editForm" action="payment-history.php" method="post">
    <input type="hidden" name="token" value="<?= $token ?>">
    <input type="hidden" name="id" id="edit-id">
    <div class="form-group">
      <label for="edit-date">Payment Date</label>
      <input type="date" name="date" id="edit-date" max="<?= $today ?>" required>
    </div>
    <div class="form-group">
      <label for="edit-amount">Payment Amount</label>
      <input type="number" name="amount" id="edit-amount" min="0.01" step="0.01" required>
    </div>
    <p id="message" class="message error" role="alert"></p>
    <div class="form-buttons">
      <button type="button" class="outline-button" id="edit-cancel">Cancel</button>
      <button type="submit" class="dark-button">Save Changes</button>
    </div>
  </form>
</dialog>
<script src="js/history.js?v=3" defer></script>
<?php require __DIR__ . "/View/footer.php"; ?>
