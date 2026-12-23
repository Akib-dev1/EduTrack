const form = document.getElementById("payment-form");
const student = document.getElementById("student");
const batch = document.getElementById("batch");
const month = document.getElementById("billing-month-input");
const amount = document.getElementById("amount");
const submit = form.querySelector('[type="submit"]');
const message = document.getElementById("message");
const expected = document.getElementById("expected-fee");
const paid = document.getElementById("already-paid");
const remaining = document.getElementById("remaining");
const paidNote = document.getElementById("paid-note");
const note = document.getElementById("remaining-note");
const paymentDate = byId("payment-date");
let enrollments = [];
let balanceRequest;
let firstLoad = true;

function renderPage(data) {
  const selected = firstLoad ? new URLSearchParams(location.search).get("enrollment") : batch.value;
  enrollments = data.enrollments;
  const current = enrollments.find(item => String(item.id) === selected);
  const studentId = firstLoad && current ? current.student_id : student.value;
  firstLoad = false;
  paymentDate.max = data.today;
  paymentDate.defaultValue = data.today;
  form.hidden = !enrollments.length;
  byId("no-enrollments").hidden = !form.hidden;
  byId("no-enrollments").textContent = "No enrollments found. Enroll a student before collecting fees.";

  student.options.length = 1;
  let previousId;
  for (const row of enrollments) {
    if (row.student_id !== previousId) {
      student.add(new Option(row.full_name + " (STU-" + row.student_id + ")", row.student_id));
      previousId = row.student_id;
    }
  }
  student.value = studentId;
  if (student.selectedIndex < 0) student.selectedIndex = 0;
  fillBatches(selected);
}

function fillBatches(selected) {
  batch.replaceChildren();
  for (const row of enrollments) {
    if (String(row.student_id) === student.value) batch.add(new Option(row.label, row.id));
  }
  if (!batch.options.length) batch.add(new Option("Choose a student first", ""));
  if (selected) batch.value = selected;
  if (batch.selectedIndex < 0) {
    student.value = "";
    batch.replaceChildren(new Option("Choose a student first", ""));
    amount.value = "";
    message.textContent = "This enrollment is no longer available.";
  }
  refreshBalance();
}

function refreshBalance() {
  if (balanceRequest) balanceRequest.abort();
  submit.disabled = true;
  const params = {};
  if (month.validity.valid) params.month = month.value;
  if (batch.value) params.enrollment = batch.value;
  updateAddress(params);
  byId("view-dues").href = month.validity.valid ? "due-fees.php?month=" + month.value : "due-fees.php";
  if (!batch.value || !month.validity.valid) {
    expected.textContent = paid.textContent = remaining.textContent = "—";
    paidNote.textContent = "";
    note.textContent = "Choose a student, batch and month.";
    return;
  }
  const url = "fee-collection.php?balance=1&" + new URLSearchParams(params);
  balanceRequest = requestJson(url, null, function (bill) {
    expected.textContent = bill.expected;
    paid.textContent = bill.paid;
    remaining.textContent = bill.remaining;
    paidNote.textContent = bill.lastDate ? "Last paid on " + bill.lastDate : "No payments recorded";
    amount.max = bill.maximum;
    submit.disabled = Number(bill.maximum) <= 0;
    note.textContent = submit.disabled ? "Fully paid" : "Maximum payment " + bill.remaining;
  }, function (error) {
    expected.textContent = paid.textContent = remaining.textContent = "—";
    paidNote.textContent = "";
    note.textContent = error;
  });
}

function changeBill() {
  amount.value = "";
  message.textContent = "";
  expected.textContent = paid.textContent = remaining.textContent = "—";
  paidNote.textContent = "";
  note.textContent = "Loading balance…";
  if (this === student) fillBatches("");
  else refreshBalance();
}

student.onchange = batch.onchange = month.onchange = changeBill;
form.oninput = function () {
  document.querySelector(".message.success").textContent = "";
  message.textContent = "";
};
byId("clear").onclick = function () {
  form.reset();
  student.value = "";
  month.value = paymentDate.max.slice(0, 7);
  form.oninput();
  fillBatches("");
};
form.onsubmit = function (event) {
  event.preventDefault();
  savePayment(form, function () {
    submit.disabled = true;
    paid.textContent = remaining.textContent = "—";
    note.textContent = "Updating balance…";
    amount.value = "";
    paymentDate.value = paymentDate.max;
    byId("reference").value = "";
    byId("method").value = "cash";
  });
};

loadPage();
