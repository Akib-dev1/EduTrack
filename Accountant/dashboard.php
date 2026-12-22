<?php
$page = "dashboard";
require __DIR__ . "/Controller/AccountantController.php";
require __DIR__ . "/View/header.php";
?>
<div class="page-top">
  <div class="page-text">
    <h3 class="heading">Welcome, <?= htmlspecialchars($name) ?></h3>
    <p>Fee overview for <span class="month-name"></span></p>
  </div>
  <div class="page-actions">
    <button type="button" class="outline-button" id="refresh-data">Refresh</button>
    <form class="select-box" method="get">
      <label for="billing-month">Billing month</label>
      <input type="month" name="month" id="billing-month" value="<?= $monthValue ?>" required>
    </form>
    <a class="outline-button" href="due-fees.php?month=<?= $monthValue ?>">View Due Fees</a>
    <a class="dark-button" href="fee-collection.php?month=<?= $monthValue ?>">+ Collect Fee</a>
  </div>
</div>

<div class="detail-card-box">
  <div class="detail-card">
    <div class="card-title">
      <h5>Expected Fees</h5>
      <span class="icon-gray"><i class="fa-regular fa-credit-card"></i></span>
    </div>
    <p id="expected-total">—</p>
    <div class="card-footer"><span class="dot"></span>Agreed tuition for <span class="month-name"></span></div>
  </div>
  <div class="detail-card">
    <div class="card-title">
      <h5>Payments Received</h5>
      <span class="icon-green"><i class="fa-solid fa-check"></i></span>
    </div>
    <p id="paid-total">—</p>
    <div class="card-footer">
      <span class="green-text" id="rate"></span>
      · <span id="payment-count">—</span> payments
    </div>
  </div>
  <div class="detail-card">
    <div class="card-title">
      <h5>Outstanding Balance</h5>
      <span class="icon-red"><i class="fa-solid fa-exclamation"></i></span>
    </div>
    <p class="red-text" id="outstanding-total">—</p>
    <div class="card-footer red-text"><span id="previous-due">—</span> outstanding from earlier months</div>
  </div>
</div>

<div class="payment-box">
  <div class="payment-top">
    <div class="payment-text">
      <div class="payment-title"><h4>Recent Payments</h4></div>
      <p>Latest six payments credited to <span class="month-name"></span> · <a href="payment-history.php">View all payments →</a></p>
    </div>
    <div class="table-tools">
      <div class="search-box">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="search" id="search" placeholder="Search student, payment ID, batch..." aria-label="Search payments">
      </div>
      <button type="button" class="filter-button" id="filter">Filter</button>
    </div>
  </div>
  <?php require __DIR__ . "/View/payments.php"; ?>
</div>
<script src="js/monthly.js?v=3" defer></script>
<?php require __DIR__ . "/View/footer.php"; ?>
