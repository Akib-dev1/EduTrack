const search = document.querySelector("#search, #due-search");
const dashboard = monthSelector.id === "billing-month";
let currentMonth;

// Keep the summary cards for the whole month, even during a search.
function searchRows() {
  const term = search.value.trim().toLowerCase();
  let count = 0;
  for (const row of document.querySelectorAll("tbody tr")) {
    const text = row.cells[0].textContent + " " + row.cells[1].textContent + " " + row.cells[2].textContent;
    row.hidden = !text.toLowerCase().includes(term) || (dashboard && count >= 6);
    if (!row.hidden) count++;
  }
  byId("empty").hidden = count > 0;
}

function showDues(data) {
  byId("due-student-count").textContent = data.studentCount;
  byId("batch-count").textContent = data.batchCount;
  byId("due-total").textContent = data.outstanding;
  const table = document.querySelector(".due-table tbody");
  table.replaceChildren();
  for (const fee of data.dues) {
    const row = byId("due-row").content.querySelector("tr").cloneNode(true);
    studentCell(row.cells[0], fee);
    row.cells[1].textContent = fee.phone;
    row.cells[2].textContent = fee.batch_name;
    row.cells[3].textContent = fee.charge;
    row.cells[4].textContent = fee.paid;
    row.cells[5].textContent = fee.due;
    row.cells[5].classList.add(fee.partial ? "orange-text" : "red-text");
    const status = row.querySelector(".status");
    status.textContent = fee.partial ? "Partial" : "Unpaid";
    status.classList.add(fee.partial ? "partial" : "unpaid");
    row.querySelector("a").href = "fee-collection.php?enrollment=" + fee.id + "&month=" + data.month;
    table.appendChild(row);
  }
  byId("empty").textContent = data.dues.length
    ? "No outstanding fees match the search." : "No outstanding fees for this month.";
}

function renderPage(data) {
  currentMonth = data.today.slice(0, 7);
  monthSelector.value = monthSelector.defaultValue = data.month;
  const params = {month: data.month};
  if (!dashboard && search.value) params.search = search.value;
  updateAddress(params);
  for (const label of document.querySelectorAll(".month-name")) label.textContent = data.monthName;
  for (const link of document.querySelectorAll(".page-actions a")) {
    link.search = "?month=" + data.month;
  }
  byId("previous-due").textContent = data.previousDue;
  if (dashboard) {
    byId("expected-total").textContent = data.expected;
    byId("paid-total").textContent = data.paid;
    byId("outstanding-total").textContent = data.outstanding;
    byId("rate").textContent = data.rate;
    byId("payment-count").textContent = data.payments.length;
    showPayments(data.payments);
  } else {
    showDues(data);
  }
  searchRows();
}

function loadMonth() {
  if (!monthSelector.validity.valid) {
    monthSelector.value = monthSelector.defaultValue;
    return;
  }
  loadPage();
}

monthSelector.onchange = loadMonth;
monthSelector.form.onsubmit = function (event) {
  event.preventDefault();
  loadMonth();
};
search.oninput = searchRows;
if (dashboard) {
  byId("filter").onclick = loadMonth;
} else {
  byId("clear").onclick = function () {
    search.value = "";
    monthSelector.value = currentMonth || monthSelector.defaultValue;
    loadMonth();
  };
}
loadPage();
