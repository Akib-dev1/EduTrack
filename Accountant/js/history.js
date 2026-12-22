const filters = document.querySelector(".filter-form");
const student = document.getElementById("student-filter");
const batch = document.getElementById("batch-filter");
const month = document.getElementById("month-filter");
const edit = document.getElementById("editModal");
const form = document.getElementById("editForm");
const amount = document.getElementById("edit-amount");

function filterHistory() {
  let count = 0;
  for (const row of document.querySelectorAll("tbody tr")) {
    row.hidden = (student.value !== "" && student.value !== row.dataset.student)
              || (batch.value !== "" && batch.value !== row.dataset.batch)
              || (month.value !== "" && month.value !== row.dataset.month);
    if (!row.hidden) count++;
  }
  document.getElementById("empty").hidden = count > 0;
}

function openEdit(row) {
  document.getElementById("edit-title").textContent = "Edit " + row.cells[0].textContent;
  document.getElementById("edit-info").textContent = row.cells[1].innerText + " · " +
    row.cells[2].textContent + " · " + row.cells[3].textContent + " · Maximum ৳" + row.dataset.max;
  document.getElementById("edit-id").value = row.dataset.id;
  document.getElementById("edit-date").value = row.dataset.date;
  amount.value = row.dataset.amount;
  amount.max = row.dataset.max;
  document.getElementById("message").textContent = "";
  edit.showModal();
}

document.getElementById("edit-cancel").onclick = function () { edit.close(); };
form.onsubmit = function (event) {
  event.preventDefault();
  savePayment(form, function () {
    edit.close();
  });
};
edit.oncancel = function (event) {
  if (saving) event.preventDefault();
};

function fillFilter(select, items) {
  const selected = select.value || new URLSearchParams(location.search).get(select.name);
  select.options.length = 1;
  for (const item of items) select.add(new Option(item.name, item.id));
  select.value = selected || "";
  if (select.selectedIndex < 0) select.selectedIndex = 0;
}

function applyFilters() {
  const params = new URLSearchParams();
  for (const select of filters.querySelectorAll("select")) {
    if (select.value) params.set(select.name, select.value);
  }
  updateAddress(params);
  filterHistory();
}

function renderPage(data) {
  fillFilter(student, data.students);
  fillFilter(batch, data.batches);
  fillFilter(month, data.months);
  byId("edit-date").max = data.today;
  showPayments(data.payments);
  applyFilters();
}

filters.onchange = applyFilters;
filters.onsubmit = function (event) {
  event.preventDefault();
  applyFilters();
  loadPage();
};
byId("clear").onclick = function () {
  filters.reset();
  applyFilters();
  loadPage();
};
loadPage();
