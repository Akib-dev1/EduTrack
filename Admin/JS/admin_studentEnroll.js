const url = "admin_studentEnroll.php?format=json";
const message = document.getElementById("enrollmentMessage");
const search = document.getElementById("enrollment-search");
const batchFilter = document.getElementById("enrollment-batch");
const statusFilter = document.getElementById("enrollment-status");
const studentSelect = document.getElementById("enrollStudent");
const batchSelect = document.getElementById("enrollBatch");
const enrollForm = document.getElementById("enrollForm");
const editForm = document.getElementById("editEnrollForm");
const endForm = document.getElementById("endEnrollForm");

let enrollments = [];
let currentMonth = "";

function disableButtons(section, disabled) {
  section.querySelectorAll("button").forEach(function (button) {
    button.disabled = disabled;
  });
}

// AJAX GET loads the table and both dropdowns after the page opens or a save succeeds.
function loadEnrollments() {
  const page = document.querySelector(".enrollment-page");
  disableButtons(page, true);
  search.disabled = batchFilter.disabled = statusFilter.disabled = true;

  const xhr = new XMLHttpRequest();
  xhr.open("GET", url, true);
  xhr.timeout = 15000;

  xhr.onload = function () {
    if (xhr.status !== 200) {
      showLoadError();
      return;
    }

    try {
      const data = JSON.parse(xhr.responseText);
      enrollments = data.enrollments;
      currentMonth = data.currentMonth;
      fillOptions(data.students, data.batches);
      showSummary();
      showEnrollments();
    } catch (error) {
      showLoadError();
      return;
    }

    disableButtons(page, false);
    search.disabled = batchFilter.disabled = statusFilter.disabled = false;
  };

  xhr.onerror = showLoadError;
  xhr.ontimeout = showLoadError;
  xhr.send();
}

function showLoadError() {
  message.className = "en-alert-error";
  message.textContent = "Could not load enrollments. Refresh the page or sign in again.";
  document.getElementById("recordCount").textContent = "Enrollment list unavailable.";
}

function addOption(select, id, name) {
  const option = document.createElement("option");
  option.value = id;
  option.textContent = name;
  select.appendChild(option);
  return option;
}

function fillOptions(students, batches) {
  const selectedBatch = batchFilter.value;

  // Keep the first placeholder and remove the old options.
  studentSelect.options.length = 1;
  batchSelect.options.length = 1;
  batchFilter.options.length = 1;

  students.forEach(function (student) {
    addOption(studentSelect, student.id, student.full_name + " (" + student.username + ")");
  });

  batches.forEach(function (batch) {
    const name = batch.name + " (" + batch.course_name + ")";
    addOption(batchFilter, batch.id, name);

    if (batch.status === "active" && batch.course_active == 1) {
      const option = addOption(batchSelect, batch.id, name);
      option.dataset.fee = batch.monthly_fee;
    }
  });

  batchFilter.value = selectedBatch;
  studentSelect.options[0].textContent = students.length ? "Select student" : "No active students";
  batchSelect.options[0].textContent = batchSelect.length > 1 ? "Select batch" : "No active batches";
}

function showFee(amount) {
  const fee = Number(amount);
  const decimals = Number.isInteger(fee) ? 0 : 2;
  return "৳" + fee.toLocaleString("en-US", { minimumFractionDigits: decimals });
}

function showMonth(date) {
  if (!date) {
    return "Ongoing";
  }

  const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
  const year = date.slice(0, 4);
  const month = Number(date.slice(5, 7));
  return months[month - 1] + " " + year;
}

// Both the start month and the end month are included.
function getStatus(record) {
  if (record.start_month > currentMonth) {
    return "upcoming";
  }

  if (record.end_month && record.end_month < currentMonth) {
    return "ended";
  }

  return "active";
}

// These cards describe all records, even when a search hides some rows.
function showSummary() {
  let active = 0;
  let ended = 0;
  let totalPaisa = 0;
  const students = [];
  const batches = [];

  enrollments.forEach(function (record) {
    const status = getStatus(record);
    if (status === "ended") {
      ended++;
    }

    if (status === "active") {
      active++;
      totalPaisa += Math.round(Number(record.agreed_monthly_fee) * 100);

      // A student in two batches counts once in the student total.
      if (!students.includes(record.student_id)) {
        students.push(record.student_id);
      }
      if (!batches.includes(record.batch_id)) {
        batches.push(record.batch_id);
      }
    }
  });

  document.getElementById("activeBatches").textContent = batches.length;
  document.getElementById("activeEnrollments").textContent = active;
  document.getElementById("endedEnrollments").textContent = ended;
  document.getElementById("monthlyFees").textContent = showFee(totalPaisa / 100);
  document.getElementById("studentCount").textContent =
    students.length === 1 ? "1 student currently enrolled" : students.length + " students currently enrolled";
}

function showEnrollments() {
  const body = document.getElementById("enrollmentRows");
  const keyword = search.value.trim().toLowerCase();
  body.innerHTML = "";
  let count = 0;
  let active = 0;
  let ended = 0;
  let upcoming = 0;

  enrollments.forEach(function (record) {
    const status = getStatus(record);
    const student = record.full_name + " " + record.username + " #" + record.student_id;

    if (!student.toLowerCase().includes(keyword)) {
      return;
    }
    if (batchFilter.value && batchFilter.value !== String(record.batch_id)) {
      return;
    }
    if (statusFilter.value && statusFilter.value !== status) {
      return;
    }

    count++;
    if (status === "active") {
      active++;
    } else if (status === "ended") {
      ended++;
    } else {
      upcoming++;
    }

    addRow(record, status);
  });

  document.getElementById("filterCount").textContent =
    active + " active · " + ended + " ended · " + upcoming + " upcoming";

  const footer = document.getElementById("recordCount");
  if (enrollments.length === 0) {
    footer.textContent = "No enrollments yet. Select Enroll Student to get started.";
  } else if (count === 0) {
    footer.textContent = "No enrollments match your search or filters.";
  } else {
    footer.textContent = "Showing " + count + " of " + enrollments.length + " enrollments";
  }
}

// Copy the HTML template once for each matching enrollment.
function addRow(record, status) {
  const row = document.getElementById("enrollmentRow").content.cloneNode(true);
  const words = record.full_name.trim().split(/\s+/);
  let initials = words[0].charAt(0);
  if (words.length > 1) {
    initials += words[words.length - 1].charAt(0);
  }

  row.querySelector(".en-avatar").textContent = initials.toUpperCase();
  row.querySelector(".en-student-name").textContent = record.full_name;
  row.querySelector(".en-student-id").textContent = "#" + record.student_id + " · " + record.username;
  row.querySelector(".en-batch-name").textContent = record.batch_name;
  row.querySelector(".en-course").textContent = record.course_name;
  row.querySelector(".start-month").textContent = showMonth(record.start_month);
  row.querySelector(".end-month").textContent = showMonth(record.end_month);
  row.querySelector(".en-fee-column").textContent = showFee(record.agreed_monthly_fee);
  row.querySelector(".en-status").classList.add("en-status-" + status);
  row.querySelector(".status-label").textContent = status.charAt(0).toUpperCase() + status.slice(1);

  row.querySelector(".en-edit-button").onclick = function () {
    openEdit(record);
  };

  const button = row.querySelector(".en-end-button");

  if (status === "ended") {
    row.querySelector("tr").classList.add("en-soft-row");
    button.className = "en-reenroll-button";
    button.textContent = "Re-enroll";
  } else if (status === "upcoming" || record.end_month === currentMonth) {
    button.classList.add("en-hidden");
  }

  button.onclick = function () {
    openConfirmation(record, status);
  };

  document.getElementById("enrollmentRows").appendChild(row);
}

// Form actions
function openForm(form) {
  form.reset();
  form.querySelector(".form-error").textContent = "";
  form.closest(".en-modal").classList.add("open");
}

function openEnroll() {
  openForm(enrollForm);
  document.getElementById("enrollFee").textContent = "—";
}

batchSelect.onchange = function () {
  const option = batchSelect.options[batchSelect.selectedIndex];
  document.getElementById("enrollFee").textContent = showFee(option.dataset.fee);
};

function openEdit(record) {
  openForm(editForm);
  document.getElementById("editEnrollId").value = record.id;
  document.getElementById("editTitle").textContent = "Edit Enrollment — " + record.full_name;
  document.getElementById("editEnrollStudent").value = record.full_name + " (" + record.username + ")";
  document.getElementById("editEnrollBatch").value = record.batch_name + " (" + record.course_name + ")";
  document.getElementById("editEnrollFee").textContent = showFee(record.agreed_monthly_fee) + " / month";

  // Month inputs expect YYYY-MM without the day.
  document.getElementById("editEnrollStart").value = record.start_month.slice(0, 7);
  document.getElementById("editEnrollEnd").value = record.end_month ? record.end_month.slice(0, 7) : "";
}

function openConfirmation(record, status) {
  openForm(endForm);
  document.getElementById("endEnrollId").value = record.id;
  document.getElementById("endEnrollSub").textContent = record.batch_name + " · " + record.full_name;
  const action = document.getElementById("endEnrollAction");
  const title = document.getElementById("confirmTitle");
  const detail = document.getElementById("confirmMessage");
  const button = document.getElementById("confirmEndButton");

  if (status === "ended") {
    action.value = "reenroll";
    title.textContent = "Re-enroll this student?";
    detail.textContent = "This removes the " + showMonth(record.end_month) +
      " end date. The original fee of " + showFee(record.agreed_monthly_fee) +
      " per month will apply continuously, including any months in the gap.";
    button.textContent = "Re-enroll";
    button.className = "en-btn en-btn-dark";
  } else {
    action.value = "end";
    title.textContent = "End this enrollment?";
    detail.textContent = showMonth(currentMonth) +
      " will be the last billable month. The enrollment stays active through this month. Past records will be preserved.";
    button.textContent = "End Enrollment";
    button.className = "en-btn en-btn-danger";
  }
}

// AJAX POST sends the form to PHP. Leave it open if the request fails.
function saveEnrollment(event) {
  event.preventDefault();

  const form = event.currentTarget;
  const error = form.querySelector(".form-error");

  if (form.querySelector('button[type="submit"]').disabled) {
    return;
  }

  const data = new FormData(form);
  if (form === enrollForm) {
    // PHP compares this preview with the latest batch fee before saving.
    data.append("previewFee", batchSelect.options[batchSelect.selectedIndex].dataset.fee);
  }

  const start = data.get("enrollStart");
  const end = data.get("enrollEnd");

  if (end && end < start) {
    error.textContent = "End month cannot be before start month.";
    return;
  }

  error.textContent = "";
  message.textContent = "";
  disableButtons(form, true);

  const xhr = new XMLHttpRequest();
  xhr.open("POST", url, true);
  xhr.timeout = 15000;

  xhr.onload = function () {
    disableButtons(form, false);

    try {
      const result = JSON.parse(xhr.responseText);

      if (xhr.status !== 200 || !result.success) {
        error.textContent = result.message;
        return;
      }

      form.closest(".en-modal").classList.remove("open");
      message.className = "";
      message.textContent = result.message;
      message.scrollIntoView({ block: "nearest" });
      loadEnrollments();
    } catch (parseError) {
      error.textContent = "Could not confirm the save. Refresh the page or sign in again.";
    }
  };

  xhr.onerror = xhr.ontimeout = function () {
    disableButtons(form, false);
    error.textContent = "Save unconfirmed. Refresh the page before retrying.";
  };

  xhr.send(data);
}

search.oninput = showEnrollments;
batchFilter.onchange = showEnrollments;
statusFilter.onchange = showEnrollments;
document.getElementById("openEnroll").onclick = openEnroll;

document.querySelectorAll('.en-modal button[type="button"]').forEach(function (button) {
  button.onclick = function () {
    button.closest(".en-modal").classList.remove("open");
  };
});

enrollForm.onsubmit = saveEnrollment;
editForm.onsubmit = saveEnrollment;
endForm.onsubmit = saveEnrollment;

loadEnrollments();
