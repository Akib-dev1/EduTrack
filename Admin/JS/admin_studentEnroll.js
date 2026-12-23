const url = "admin_studentEnroll.php?format=json";
const message = document.getElementById("enrollmentMessage");
const search = document.getElementById("enrollment-search");
const batchFilter = document.getElementById("enrollment-batch");
const statusFilter = document.getElementById("enrollment-status");
const studentList = document.getElementById("studentList");
const studentSearch = document.getElementById("studentSearch");
const transferForm = document.getElementById("transferForm");
const transferBatch = document.getElementById("transferBatch");
const transferMonth = document.getElementById("transferMonth");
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
function loadEnrollments(openNew) {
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
    if (openNew) {
      openEnroll();
    }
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
  studentList.textContent = "";
  batchSelect.options.length = 1;
  batchFilter.options.length = 1;

  students.forEach(function (student) {
    const row = document.getElementById("studentOption").content.cloneNode(true);
    row.querySelector("input").value = student.id;
    row.querySelector("span").textContent = student.full_name + " (" + student.username + ")";
    studentList.appendChild(row);
  });

  batches.forEach(function (batch) {
    const name = batch.name + " (" + batch.course_name + ")";
    addOption(batchFilter, batch.id, name);

    if (batch.status === "active" && batch.course_active == 1 && batch.teacher_active == 1) {
      const option = addOption(batchSelect, batch.id, name);
      option.dataset.fee = batch.monthly_fee;
    }
  });

  batchFilter.value = selectedBatch;
  if (batchFilter.selectedIndex < 0) {
    batchFilter.value = "";
  }
  batchSelect.options[0].textContent = batchSelect.length > 1 ? "Select batch" : "No active batches";
}

function showSelection() {
  const count = studentList.querySelectorAll("input:checked").length;
  document.getElementById("studentCountLabel").textContent = count ? count + " selected" : "Select students";
  document.getElementById("saveEnrollButton").textContent = count ? "Enroll (" + count + ")" : "Enroll";
}

// Searching hides rows but keeps selections from earlier searches.
function filterStudents() {
  const keyword = studentSearch.value.trim().toLowerCase();
  let count = 0;
  for (const row of studentList.children) {
    row.hidden = !row.textContent.toLowerCase().includes(keyword);
    if (!row.hidden) {
      count++;
    }
  }
  const hint = document.getElementById("studentListMessage");
  hint.textContent = "";
  if (count === 0) {
    hint.textContent = keyword ? "No matching students." : "No active students.";
  }
}

function checkExistingStudents() {
  const existing = [];
  enrollments.forEach(function (record) {
    if (String(record.batch_id) === batchSelect.value) {
      existing.push(String(record.student_id));
    }
  });

  for (const box of studentList.querySelectorAll("input")) {
    box.disabled = existing.includes(box.value);
    if (box.disabled) {
      box.checked = false;
    }
  }
  showSelection();
}

studentSearch.oninput = filterStudents;
studentList.onchange = showSelection;
document.getElementById("selectVisible").onclick = function () {
  for (const box of studentList.querySelectorAll("input")) {
    if (!box.disabled && !box.parentElement.hidden) {
      box.checked = true;
    }
  }
  showSelection();
};
document.getElementById("clearStudents").onclick = function () {
  for (const box of studentList.querySelectorAll("input")) {
    box.checked = false;
  }
  showSelection();
};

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
    footer.textContent = "No enrollments yet. Select Enroll Students to get started.";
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

  row.querySelector(".en-transfer-button").onclick = function () {
    openTransfer(record);
  };
  row.querySelector(".en-cancel-button").onclick = function () {
    openConfirmation(record, "cancel");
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
  document.getElementById("studentPicker").open = true;
  document.getElementById("enrollStart").value = currentMonth.slice(0, 7);
  checkExistingStudents();
  filterStudents();
  document.getElementById("enrollFee").textContent = "—";
}

batchSelect.onchange = function () {
  const option = batchSelect.options[batchSelect.selectedIndex];
  document.getElementById("enrollFee").textContent = showFee(option.dataset.fee);
  checkExistingStudents();
};

function openTransfer(record) {
  openForm(transferForm);
  document.getElementById("transferId").value = record.id;
  document.getElementById("transferOriginal").value = record.batch_id;
  document.getElementById("transferStudent").textContent = record.full_name + " · " + record.batch_name;
  document.getElementById("transferFee").textContent = "—";

  transferBatch.options.length = 1;
  for (const option of batchSelect.options) {
    if (option.value && option.value !== String(record.batch_id)) {
      transferBatch.appendChild(option.cloneNode(true));
    }
  }
  transferBatch.options[0].textContent = transferBatch.length > 1 ? "Select batch" : "No other active batches";
  transferBatch.value = "";

  transferMonth.min = record.start_month.slice(0, 7);
  transferMonth.max = record.end_month ? record.end_month.slice(0, 7) : "9999-12";
  const month = currentMonth.slice(0, 7);
  transferMonth.value = month < transferMonth.min || month > transferMonth.max ? transferMonth.min : month;
  showTransferNote();
}

function showTransferNote() {
  const note = document.getElementById("transferNote");
  if (transferMonth.value === transferMonth.min) {
    note.textContent = "This replaces the original batch and fee for the whole enrollment.";
  } else {
    note.textContent = "Earlier months stay in the original batch at the original fee.";
  }
}

transferMonth.onchange = showTransferNote;
transferBatch.onchange = function () {
  const option = transferBatch.options[transferBatch.selectedIndex];
  document.getElementById("transferFee").textContent = showFee(option.dataset.fee);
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

  if (status === "cancel") {
    action.value = "cancel";
    document.getElementById("cancelOriginal").value = record.batch_id;
    title.textContent = "Cancel this enrollment?";
    detail.textContent = "This permanently removes the enrollment and its billing period. " +
      "Use End Enrollment to keep past months. Cancellation cannot be undone.";
    button.textContent = "Cancel Enrollment";
    button.className = "en-btn en-btn-danger";
  } else if (status === "ended") {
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
    if (!studentList.querySelector("input:checked")) {
      error.textContent = "Select at least one student.";
      return;
    }
    // PHP compares this preview with the latest batch fee before saving.
    data.append("previewFee", batchSelect.options[batchSelect.selectedIndex].dataset.fee);
  } else if (form === transferForm) {
    data.append("previewFee", transferBatch.options[transferBatch.selectedIndex].dataset.fee);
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

document.querySelectorAll('.en-modal .en-close, .en-modal-footer button[type="button"]').forEach(function (button) {
  button.onclick = function () {
    button.closest(".en-modal").classList.remove("open");
  };
});

enrollForm.onsubmit = saveEnrollment;
transferForm.onsubmit = saveEnrollment;
editForm.onsubmit = saveEnrollment;
endForm.onsubmit = saveEnrollment;

// Open the form once when arriving from New Enrollment on the dashboard.
loadEnrollments(window.location.hash === "#new");
