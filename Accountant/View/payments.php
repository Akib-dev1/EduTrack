<?php if (!isset($page)) exit(); ?>
<div class="table-box">
  <table class="payment-table">
    <thead>
      <tr>
        <th>Payment ID</th><th>Student</th><th>Batch</th><th>Billing month</th>
        <th>Payment date</th><th>Amount</th><th>Status</th><th class="action-heading">Actions</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>
  <p class="empty" id="empty">Loading payments…</p>
  <template id="payment-row">
    <tr>
      <td class="payment-id"></td><td class="student-name"></td><td></td><td></td>
      <td class="date-text"></td><td class="amount-text"></td>
      <td><span class="status"></span></td>
      <td>
        <div class="action-box">
          <?php if ($page === "payment-history") { ?>
            <button type="button" data-action="edit">Edit</button>
          <?php } else { ?>
            <button type="button" data-action="details">Details</button>
          <?php } ?>
          <button type="button" data-action="receipt">Receipt</button>
        </div>
      </td>
    </tr>
  </template>
</div>
<dialog id="receipt" aria-labelledby="receipt-title">
  <h2 id="receipt-title">EduTrack payment receipt</h2>
  <dl id="receipt-details"></dl>
  <form method="dialog" class="form-buttons">
    <button class="outline-button">Close</button>
    <button class="dark-button" type="button" id="print-receipt">Print / Save PDF</button>
  </form>
</dialog>
<script src="js/payments.js?v=3" defer></script>
