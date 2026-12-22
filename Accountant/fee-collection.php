<?php
$page = "fee-collection";
require __DIR__ . "/Controller/AccountantController.php";
require __DIR__ . "/View/header.php";
?>
<div class="page-top">
  <div class="page-text">
    <h3 class="heading">Fee Collection</h3>
    <p>Record a payment received at the center.</p>
  </div>
  <div class="page-actions">
    <button type="button" class="outline-button" id="refresh-data">Refresh</button>
    <a class="outline-button" id="view-dues" href="due-fees.php?month=<?= $monthValue ?>">View Due Fees</a>
    <a class="outline-button" href="payment-history.php">Payment History</a>
  </div>
</div>

<div class="form-box">
  <div class="form-top">
    <div class="form-title">
      <h4>Record Student Fee Payment</h4>
      <p>Choose the month the payment covers, then enter the date you received it.</p>
    </div>
  </div>
  <p class="message success" role="status"></p>
  <p id="no-enrollments">Loading enrollments…</p>
  <form id="payment-form" hidden method="post" action="fee-collection.php">
    <input type="hidden" name="token" value="<?= $token ?>">
    <div class="form-grid">
      <div class="form-group">
        <label for="student">Select Student</label>
        <select name="student" id="student" required>
          <option value="">Choose a student</option>
        </select>
      </div>
      <div class="form-group">
        <label for="batch">Select Enrollment / Batch</label>
        <select name="enrollment" id="batch" required>
          <option value="">Choose a student first</option>
        </select>
      </div>
      <div class="form-group">
        <label for="billing-month-input">Billing Month</label>
        <div class="input-box">
          <input type="month" name="month" id="billing-month-input" value="<?= $monthValue ?>" required>
        </div>
      </div>
      <div class="form-group">
        <label for="payment-date">Payment Date</label>
        <div class="input-box">
          <input type="date" name="date" id="payment-date" value="<?= $today ?>" max="<?= $today ?>" required>
        </div>
      </div>
    </div>
    <div class="balance-box" aria-live="polite">
      <div class="balance-item line">
        <h5>1. Expected Fee</h5>
        <p class="balance-amount" id="expected-fee">—</p>
        <span id="expected-note">Agreed monthly fee</span>
      </div>
      <div class="balance-item line">
        <h5>2. Already Paid</h5>
        <p class="balance-amount" id="already-paid">—</p>
        <span id="paid-note"></span>
      </div>
      <div class="balance-item">
        <h5>3. Remaining Balance</h5>
        <p class="balance-amount orange-text" id="remaining">—</p>
        <span id="remaining-note"></span>
      </div>
    </div>
    <div class="form-grid">
      <div class="form-group">
        <label for="amount">Payment Amount</label>
        <div class="input-box">
          <span class="taka-sign">৳</span>
          <input type="number" name="amount" id="amount" min="0.01" step="0.01" required>
          <span class="currency">BDT</span>
        </div>
      </div>
      <div class="form-group">
        <label for="method">Payment Method</label>
        <select id="method" name="method" required>
          <?php foreach ($methods as $key => $label) { ?>
            <option value="<?= $key ?>"><?= $label ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="form-group">
        <label for="reference">Reference number (optional)</label>
        <div class="input-box">
          <input type="text" id="reference" name="reference" maxlength="100">
        </div>
      </div>
    </div>
    <p class="message error" id="message" role="alert"></p>
    <div class="form-bottom">
      <p class="form-note">Partial payments are allowed up to the remaining balance.</p>
      <div class="form-buttons">
        <button type="button" id="clear" class="outline-button">Clear Form</button>
        <button type="submit" class="dark-button" disabled>Save Payment</button>
      </div>
    </div>
  </form>
  <script src="js/collection.js?v=3" defer></script>
</div>
<?php require __DIR__ . "/View/footer.php"; ?>
