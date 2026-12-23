const loadForm = byId("loadForm");
const panel = byId("attendancePanel");
const batch = byId("attBatch");
const date = byId("classDate");
const table = byId("attendanceRows");
const empty = byId("attendanceEmpty");

function updateProgress() {
  const present = table.querySelectorAll('input[value="present"]:checked').length;
  const absent = table.querySelectorAll('input[value="absent"]:checked').length;
  byId("attProgress").textContent = (present + absent) + " of " + table.rows.length + " marked · " +
    present + " present · " + absent + " absent";
}

function renderPage(data, params) {
  fillBatches(batch, data.batches, params.get("batch"));
  date.max = data.today;
  date.value = data.date;
  batch.required = data.batches.length > 0;
  const selected = data.batches.find(item => String(item.id) === batch.value);
  panel.hidden = !data.rows.length;
  empty.hidden = !panel.hidden;
  panel.querySelector(".error-box").classList.remove("show");
  table.replaceChildren();
  if (!data.batches.length) empty.textContent = "No batches are assigned to you yet.";
  else if (!selected) empty.textContent = "Choose a batch and class date to load students.";
  else empty.textContent = "No students were enrolled in this batch for the selected month.";
  if (panel.hidden) return;

  panel.elements.batch.value = selected.id;
  panel.elements.date.value = data.date;
  byId("attendanceTitle").textContent = selected.name + " · " + displayDate(data.date);
  byId("schedule").textContent = selected.schedule_text;

  for (const student of data.rows) {
    const row = studentRow(student);
    for (const radio of row.querySelectorAll("input")) {
      radio.name = "attendance[" + student.enrollment_id + "]";
      radio.defaultChecked = student.status === radio.value;
    }
    table.appendChild(row);
  }
  updateProgress();
}

function loadStudents() {
  if (!allowChange()) {
    batch.value = panel.elements.batch.value;
    date.value = panel.elements.date.value;
    return;
  }
  if (!date.validity.valid) {
    panel.hidden = true;
    date.reportValidity();
    return;
  }
  const params = {date: date.value};
  if (batch.value) params.batch = batch.value;
  changeSelection(params);
}

loadForm.onsubmit = function (event) {
  event.preventDefault();
  loadStudents();
};
batch.onchange = date.onchange = loadStudents;

panel.onchange = updateProgress;
panel.onreset = function () {
  dirty = false;
  panel.querySelector(".error-box").classList.remove("show");
  setTimeout(updateProgress, 0);
};
byId("markAll").onclick = function () {
  for (const radio of table.querySelectorAll('input[value="present"]')) {
    radio.checked = true;
  }
  dirty = true;
  notifyTeacher("");
  updateProgress();
};
panel.onsubmit = function (event) {
  event.preventDefault();
  saveForm(panel);
};
startPage();
