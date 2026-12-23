function showPayments(payments) {
  const table = document.querySelector(".payment-table tbody");
  table.replaceChildren();
  for (const payment of payments) {
    const row = byId("payment-row").content.querySelector("tr").cloneNode(true);
    row.dataset.id = payment.id;
    row.dataset.student = payment.student_id;
    row.dataset.batch = payment.batch_id;
    row.dataset.month = payment.billing_month;
    row.dataset.date = payment.payment_date;
    row.dataset.amount = payment.amount;
    row.dataset.max = payment.maximum;
    row.dataset.method = payment.method;
    row.dataset.reference = payment.reference_no || "";
    row.dataset.collector = payment.collected_by;
    row.cells[0].textContent = payment.code;
    studentCell(row.cells[1], payment);
    row.cells[2].textContent = payment.batch_name;
    row.cells[3].textContent = payment.monthLabel;
    row.cells[4].textContent = payment.dateLabel;
    row.cells[5].textContent = payment.formattedAmount;
    const badge = row.querySelector(".status");
    badge.textContent = payment.status;
    badge.classList.add(payment.status.toLowerCase());
    table.appendChild(row);
  }
  byId("empty").textContent = "No payments found for this selection.";
}

const receipt = document.getElementById("receipt");
const details = document.getElementById("receipt-details");

function addDetail(label, value) {
  const title = document.createElement("dt");
  const text = document.createElement("dd");
  title.textContent = label;
  text.textContent = value;
  details.append(title, text);
}

function showReceipt(row, isReceipt) {
  document.getElementById("receipt-title").textContent =
    isReceipt ? "EduTrack payment receipt" : "Payment details";
  details.textContent = "";
  const labels = ["Receipt number", "Student", "Batch", "Billing month", "Payment date", "Amount received"];
  for (let i = 0; i < labels.length; i++) {
    addDetail(labels[i], row.cells[i].innerText);
  }
  addDetail("Method", row.dataset.method);
  addDetail("Reference", row.dataset.reference || "—");
  addDetail("Collected by", row.dataset.collector);
  if (!isReceipt) addDetail("Monthly status", row.cells[6].innerText);
  receipt.showModal();
}

document.querySelector(".payment-table").onclick = function (event) {
  const button = event.target.closest("button");
  if (!button) return;
  const row = button.closest("tr");
  if (button.dataset.action === "edit") {
    openEdit(row);
  } else {
    showReceipt(row, button.dataset.action === "receipt");
  }
};

document.getElementById("print-receipt").onclick = function () {
  window.print();
};
