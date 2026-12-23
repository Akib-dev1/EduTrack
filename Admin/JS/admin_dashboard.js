const url = "admin_dashboard.php?format=json";
const message = document.getElementById("dashboardMessage");
const search = document.getElementById("batchSearch");
const filter = document.getElementById("batchFilter");
const modal = document.getElementById("batchDetailsModal");
let batches = [];

// Load the summary and the table in one AJAX request.
function loadDashboard() {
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
      batches = data.batches;
      showSummary(data);
      showBatchSummary();
      showBatches();
      message.textContent = "";
      search.disabled = filter.disabled = false;
    } catch (error) {
      showLoadError();
    }
  };

  xhr.onerror = showLoadError;
  xhr.ontimeout = showLoadError;
  xhr.send();
}

function showLoadError() {
  message.className = "dashboard-error";
  message.textContent = "Could not load the dashboard. Refresh the page or sign in again.";
}

function showFee(amount) {
  const fee = Number(amount);
  const decimals = Number.isInteger(fee) ? 0 : 2;
  return "৳" + fee.toLocaleString("en-US", { minimumFractionDigits: decimals });
}

function showSummary(data) {
  document.getElementById("studentCount").textContent = data.students.total;
  document.getElementById("enrolledCount").textContent = data.students.enrolled + " enrolled";
  const attendance = document.getElementById("attendanceRate");
  if (data.attendance.total > 0) {
    const rate = data.attendance.present / data.attendance.total * 100;
    attendance.textContent = rate.toFixed(1) + "% attendance";
  } else {
    attendance.textContent = "No attendance recorded";
  }

  const teachers = data.teachers;
  document.getElementById("teacherCount").textContent = teachers.total;
  document.getElementById("assignedCount").textContent = teachers.assigned + " assigned";
  document.getElementById("unassignedCount").textContent = (teachers.total - teachers.assigned) + " unassigned";

  document.getElementById("monthlyFees").textContent = showFee(data.fees);
  document.getElementById("monthlyPaid").textContent = showFee(data.paid);
  document.getElementById("currentMonth").textContent = data.month;
}

// The summary uses all batches, even when the table is filtered.
function showBatchSummary() {
  let active = 0;
  let upcoming = 0;
  let inactive = 0;
  let students = 0;
  let occupied = 0;
  let capacity = 0;
  let withCapacity = 0;

  batches.forEach(function (batch) {
    if (batch.status === "active") {
      active++;
      students += Number(batch.enrolled);

      // Only batches with a capacity can contribute to the occupancy rate.
      if (batch.capacity > 0) {
        withCapacity++;
        occupied += Number(batch.enrolled);
        capacity += Number(batch.capacity);
      }
    } else if (batch.status === "upcoming") {
      upcoming++;
    } else {
      inactive++;
    }
  });

  document.getElementById("batchCount").textContent = active;
  document.getElementById("upcomingCount").textContent = upcoming + " upcoming";
  document.getElementById("inactiveCount").textContent = inactive + " inactive";
  document.getElementById("averageSize").textContent = active ? (students / active).toFixed(1) : "—";

  if (capacity > 0) {
    const percent = occupied / capacity * 100;
    document.getElementById("occupancy").textContent = percent.toFixed(1) + "%";
    document.getElementById("occupancyBar").style.width = Math.min(percent, 100) + "%";
    document.getElementById("capacityNote").textContent =
      "Based on " + withCapacity + " of " + active + " active batches";
  } else {
    document.getElementById("occupancy").textContent = active ? "No capacity set" : "No active batches";
    document.querySelector(".progress-bar").hidden = true;
  }
}

function showStatus(label, status) {
  label.className = "status " + status;
  label.textContent = status.charAt(0).toUpperCase() + status.slice(1);
}

function showBatches() {
  const body = document.getElementById("batchRows");
  const template = document.getElementById("batchRow");
  const batchMessage = document.getElementById("batchMessage");
  const keyword = search.value.trim().toLowerCase();
  body.textContent = "";
  batchMessage.textContent = "";

  batches.forEach(function (batch) {
    const text = batch.name + " " + batch.course_name + " " + batch.teacher_name;
    let matchesStatus = filter.value === "all" || filter.value === batch.status;
    if (filter.value === "current") {
      matchesStatus = batch.status === "active" || batch.status === "upcoming";
    }
    if (!matchesStatus || !text.toLowerCase().includes(keyword)) {
      return;
    }

    const row = template.content.cloneNode(true);
    row.querySelector(".batch-name").textContent = batch.name;
    row.querySelector(".course-name").textContent = batch.course_name;
    row.querySelector(".teacher-name").textContent = batch.teacher_name;
    row.querySelector(".schedule-text").textContent = batch.schedule_text;
    row.querySelector(".enrollment-text strong").textContent = batch.enrolled;
    row.querySelector(".enrollment-text span").textContent = batch.capacity ? "/ " + batch.capacity : "";
    showStatus(row.querySelector(".status"), batch.status);

    row.querySelector(".detail-btn").onclick = function () {
      showDetails(batch);
    };
    body.appendChild(row);
  });

  if (batches.length === 0) {
    batchMessage.textContent = "No batches have been added yet.";
  } else if (body.rows.length === 0) {
    batchMessage.textContent = "No batches match this search and status.";
  }
}

function showDetails(batch) {
  document.getElementById("detailName").textContent = batch.name;
  document.getElementById("detailCourse").textContent = batch.course_name;
  document.getElementById("detailTeacher").textContent = batch.teacher_name;
  document.getElementById("detailSchedule").textContent = batch.schedule_text;
  document.getElementById("detailFee").textContent = showFee(batch.monthly_fee);
  showStatus(document.getElementById("detailStatus"), batch.status);
  document.getElementById("editBatch").href = "admin_courses-batches.php?editBatch=" + batch.id;

  document.getElementById("detailCount").textContent = batch.enrolled;
  const capacity = document.getElementById("detailCapacity");
  const seats = document.getElementById("detailSeats");
  const progress = document.querySelector(".bd-progress");
  progress.hidden = !batch.capacity;

  if (batch.capacity) {
    const remaining = batch.capacity - batch.enrolled;
    capacity.textContent = "/ " + batch.capacity + " students";
    seats.textContent = remaining === 1 ? "1 seat left" : remaining + " seats left";
    if (remaining < 0) {
      seats.textContent = "Over capacity by " + Math.abs(remaining);
    }
    const percent = batch.enrolled / batch.capacity * 100;
    document.getElementById("detailBar").style.width = Math.min(percent, 100) + "%";
  } else {
    capacity.textContent = "enrolled";
    seats.textContent = "Capacity not set";
  }

  modal.classList.add("open");
  document.getElementById("detailsModalClose").focus();
}

function closeDetails() {
  modal.classList.remove("open");
}

search.oninput = showBatches;
filter.onchange = showBatches;
document.getElementById("detailsModalClose").onclick = closeDetails;
document.querySelector(".bd-backdrop").onclick = closeDetails;
document.onkeydown = function (event) {
  if (event.key === "Escape") {
    closeDetails();
  }
};

const words = document.getElementById("adminName").textContent.trim().split(/\s+/);
let initials = words[0].charAt(0);
if (words.length > 1) {
  initials += words[words.length - 1].charAt(0);
}
document.getElementById("adminInitials").textContent = initials.toUpperCase();

loadDashboard();
