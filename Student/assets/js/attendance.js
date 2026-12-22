const table = document.getElementById("attendance-table");
const message = document.getElementById("attendance-message");
const template = document.getElementById("attendance-row");

let attendance = [];

function showMessage(text) {
  message.textContent = text;
  message.hidden = text === "";
}

function showAttendance() {
  table.textContent = "";
  let present = 0;
  let absent = 0;

  attendance.forEach(function (record) {
    if (batch.value !== "all" && batch.value !== String(record.batch_id)) {
      return;
    }

    const row = template.content.cloneNode(true);
    row.querySelector(".class-date").textContent = record.class_date;
    row.querySelector(".batch-name").textContent = record.batch_name;

    const status = row.querySelector(".status");
    if (record.status === "present") {
      present++;
      status.textContent = "Present";
      status.classList.add("status-paid");
    } else {
      absent++;
      status.textContent = "Absent";
      status.classList.add("status-absent");
    }
    table.appendChild(row);
  });

  const total = present + absent;
  document.getElementById("recorded").textContent = total;
  document.getElementById("present").textContent = present;
  document.getElementById("absent").textContent = absent;
  document.getElementById("attendance-rate").textContent =
    total ? (present * 100 / total).toFixed(1) + "%" : "--";
  showMessage(total ? "" : "No attendance recorded for this selection.");
}

function renderPage(data) {
  attendance = data.attendance;
  showAttendance();
}

function loadMonth() {
  attendance = [];
  table.replaceChildren();
  document.querySelectorAll(".attendance-cards strong").forEach(function (card) {
    card.textContent = "--";
  });
  showMessage(month.validity.valid ? "Loading attendance…" : "");
  loadPage();
}

batch.onchange = showAttendance;
month.onchange = loadMonth;
byId("reset-attendance").onclick = function () {
  batch.value = "all";
  month.value = month.defaultValue;
  loadMonth();
};

loadPage();
