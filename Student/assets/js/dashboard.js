function emptyRow(table, text) {
  const cell = table.insertRow().insertCell();
  cell.colSpan = 5;
  cell.className = "empty";
  cell.textContent = text;
}

function renderPage(data) {
  const profile = data.profile;
  byId("first-name").textContent = profile.full_name.trim().split(/\s+/)[0];
  byId("student-code").textContent = "STU-" + profile.id;
  byId("full-name").textContent = profile.full_name;
  byId("username").textContent = profile.username;
  byId("phone").textContent = profile.phone;
  byId("campus").hidden = !profile.campus;
  byId("campus").querySelector("dd").textContent = profile.campus;
  for (const label of document.querySelectorAll(".current-month")) label.textContent = data.month;

  byId("total-expected").textContent = data.expected;
  byId("total-paid").textContent = data.paid;
  byId("total-due").textContent = data.due;
  const count = data.fees.length;
  byId("batch-count").textContent = count + (count === 1 ? " enrolled batch" : " enrolled batches");
  byId("unpaid-count").textContent = data.unpaidCount + (data.unpaidCount === 1 ? " unpaid item" : " unpaid items");

  const fees = byId("fees");
  const batches = byId("active-batches");
  fees.replaceChildren();
  batches.replaceChildren();
  for (const fee of data.fees) {
    const row = byId("fee-row").content.querySelector("tr").cloneNode(true);
    row.querySelector("strong").textContent = fee.batch_name;
    row.cells[1].textContent = fee.expected;
    row.cells[2].textContent = fee.paid;
    row.cells[3].textContent = fee.due;
    if (fee.status !== "Paid") row.cells[3].className = "money-due";
    const status = row.querySelector(".status");
    status.textContent = fee.status;
    if (fee.status === "Paid") status.classList.add("status-paid");
    else if (fee.status === "Unpaid") status.classList.add("status-due");
    else status.classList.add("status-unpaid");
    fees.appendChild(row);

    if (fee.batch_status !== "active") continue;
    const item = byId("batch-row").content.querySelector("tr").cloneNode(true);
    item.querySelector("strong").textContent = fee.batch_name;
    item.cells[1].textContent = fee.course_name;
    item.cells[2].textContent = fee.teacher_name;
    item.cells[3].textContent = fee.schedule_text;
    const badge = item.querySelector(".status");
    badge.textContent = Number(fee.on_leave) ? "On leave" : "Active";
    badge.classList.add(Number(fee.on_leave) ? "status-upcoming" : "status-active");
    batches.appendChild(item);
  }
  byId("active-count").textContent = batches.rows.length;
  if (!count) emptyRow(fees, "No batch charges for this month.");
  if (!batches.rows.length) emptyRow(batches, "No active batches this month.");
}
loadPage();
