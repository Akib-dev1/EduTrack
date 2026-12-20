const courseForm = document.getElementById("courseForm");
const batchForm = document.getElementById("batchForm");
const courseModal = document.getElementById("courseModal");
const batchModal = document.getElementById("batchModal");
const message = document.getElementById("courseBatchMessage");
const url = "admin_courses-batches.php?format=json";

let courses = [];
let teachers = [];

function disableButtons(section, disabled) {
  section.querySelectorAll("button").forEach(function (button) {
    button.disabled = disabled;
  });
}

// Week 12. GET reads the lists when the page opens and after each save.
function loadCoursesAndBatches(editBatchId) {
  // Prevent edits while the table still shows old records.
  disableButtons(document.querySelector(".courses-page"), true);

  const xhr = new XMLHttpRequest();
  xhr.open("GET", url, true);
  xhr.timeout = 15000;

  xhr.onload = function () {
    if (xhr.status !== 200) {
      showLoadError();
      return;
    }

    let data;
    try {
      data = JSON.parse(xhr.responseText);
    } catch (error) {
      showLoadError();
      return;
    }

    courses = data.courses;
    teachers = data.teachers;
    showCourses();
    showBatches(data.batches);
    disableButtons(document.querySelector(".courses-page"), false);

    // The dashboard's Edit Batch link includes the selected batch ID.
    if (editBatchId) {
      const batch = data.batches.find(function (item) {
        return String(item.id) === editBatchId;
      });
      if (batch) {
        openBatch(batch);
      } else {
        message.className = "cb-error";
        message.textContent = "The selected batch is unavailable.";
      }
    }
  };

  xhr.onerror = showLoadError;
  xhr.ontimeout = showLoadError;
  xhr.send();
}

function showLoadError() {
  document.getElementById("courseCount").textContent = "Unavailable";
  document.getElementById("batchCount").textContent = "Unavailable";
  message.className = "cb-error";
  message.textContent = "Could not load the lists. Refresh the page or sign in again.";
}

// The template is one empty row in the HTML. Copy it once for each record.
// textContent displays names and descriptions as plain text.
function showCourses() {
  const body = document.getElementById("coursesTableBody");
  const template = document.getElementById("courseRow");
  body.innerHTML = "";
  let count = 0;

  courses.forEach(function (course) {
    const row = template.content.cloneNode(true);
    let status = "inactive";

    if (course.is_active == 1) {
      status = "active";
      count++;
    }

    row.querySelector(".course-name").textContent = course.name;
    row.querySelector(".course-code").textContent = course.course_code;
    row.querySelector(".course-description").textContent = course.description;
    showStatus(row, status);

    row.querySelector(".edit-course-button").onclick = function () {
      openCourse(course);
    };
    row.querySelector(".delete-course-button").onclick = function () {
      openDelete("Course", course);
    };

    body.appendChild(row);
  });

  document.getElementById("courseCount").textContent =
    count === 1 ? "1 Active Course" : count + " Active Courses";
  document.getElementById("coursesTableBox").classList.toggle("cb-hidden", courses.length === 0);
  document.getElementById("coursesEmpty").classList.toggle("cb-hidden", courses.length > 0);
}

function showBatches(batches) {
  const body = document.getElementById("batchesTableBody");
  const template = document.getElementById("batchRow");
  body.innerHTML = "";
  let count = 0;

  batches.forEach(function (batch) {
    const row = template.content.cloneNode(true);

    if (batch.status === "active") {
      count++;
    }

    row.querySelector(".batch-title").textContent = batch.name;
    row.querySelector(".subject-badge").textContent = batch.course_name;
    row.querySelector(".teacher-name").textContent = batch.teacher_name;
    row.querySelector(".teacher-avatar").textContent = getInitials(batch.teacher_name);
    row.querySelector(".batch-capacity").textContent = batch.capacity || "No limit";
    row.querySelector(".batch-schedule").textContent = batch.schedule_text;
    const fee = Number(batch.monthly_fee);
    row.querySelector(".monthly-fee").textContent =
      "৳" + fee.toLocaleString("en-US", { minimumFractionDigits: Number.isInteger(fee) ? 0 : 2 });
    showStatus(row, batch.status);

    row.querySelector(".edit-batch-button").onclick = function () {
      openBatch(batch);
    };
    row.querySelector(".delete-batch-button").onclick = function () {
      openDelete("Batch", batch);
    };

    body.appendChild(row);
  });

  document.getElementById("batchCount").textContent =
    count === 1 ? "1 Active Batch" : count + " Active Batches";
  document.getElementById("batchesTableBox").classList.toggle("cb-hidden", batches.length === 0);
  document.getElementById("batchesEmpty").classList.toggle("cb-hidden", batches.length > 0);
}

function showStatus(row, status) {
  row.querySelector(".active-badge").classList.add(status);
  row.querySelector(".status-label").textContent =
    status.charAt(0).toUpperCase() + status.slice(1);
}

function getInitials(name) {
  const words = name.trim().split(/\s+/);
  let initials = words[0].charAt(0);

  if (words.length > 1) {
    initials += words[words.length - 1].charAt(0);
  }

  return initials.toUpperCase();
}

// Start with a blank form and set the hidden action and ID for each new request.
// When Edit is clicked, fill the form with the selected row.
function openCourse(course) {
  courseForm.reset();
  document.getElementById("courseError").textContent = "";
  document.getElementById("courseTitle").textContent = "Add New Course";
  document.getElementById("saveCourseButton").textContent = "Save Course";
  document.getElementById("courseAction").value = "createCourse";
  document.getElementById("courseId").value = "";

  if (course) {
    document.getElementById("courseTitle").textContent = "Edit Course";
    document.getElementById("saveCourseButton").textContent = "Save Changes";
    document.getElementById("courseAction").value = "editCourse";
    document.getElementById("courseId").value = course.id;
    document.getElementById("courseName").value = course.name;
    document.getElementById("courseDesc").value = course.description;
    courseForm.elements.courseStatus.value = course.is_active == 1 ? "active" : "inactive";
  }

  courseModal.classList.add("open");
}

const dayList = document.getElementById("batchDays");
const addDayButton = document.getElementById("addDay");

function updateDays() {
  const selects = dayList.querySelectorAll("select");
  const chosen = Array.from(selects, function (select) {
    return select.value;
  });

  selects.forEach(function (select) {
    for (const option of select.options) {
      option.disabled = !option.value || (option.value !== select.value && chosen.includes(option.value));
    }
    select.nextElementSibling.hidden = selects.length === 1;
  });
  addDayButton.hidden = selects.length === 7;
}

function addDay(day) {
  const row = document.getElementById("dayRow").content.cloneNode(true);
  const select = row.querySelector("select");
  if (day) {
    select.value = day;
  }
  select.onchange = updateDays;
  row.querySelector("button").onclick = function () {
    select.parentElement.remove();
    updateDays();
  };
  dayList.appendChild(row);
  updateDays();
}

addDayButton.onclick = function () {
  addDay();
};

// Time inputs use 24-hour values, while the table shows AM and PM.
function clockTime(time, period) {
  const parts = time.split(":");
  let hour = Number(parts[0]) % 12;
  if (period.toUpperCase() === "PM") {
    hour += 12;
  }
  return String(hour).padStart(2, "0") + ":" + (parts[1] || "00");
}

function fillSchedule(schedule) {
  dayList.textContent = "";
  const previous = document.getElementById("previousSchedule");
  previous.textContent = "";

  // Older schedules may use short days and a single AM/PM, e.g. Sun, Tue: 5-6 PM.
  const match = schedule.match(/^([^:]+):\s*(\d{1,2}(?::\d{2})?)\s*(AM|PM)?\s*[-–]\s*(\d{1,2}(?::\d{2})?)\s*(AM|PM)$/i);
  if (!match) {
    addDay();
    if (schedule) {
      previous.textContent = "Previous schedule: " + schedule;
    }
    return;
  }

  const week = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
  match[1].split(",").forEach(function (day) {
    const shortName = day.trim().slice(0, 3).toLowerCase();
    addDay(week.find(function (name) {
      return name.toLowerCase().startsWith(shortName);
    }));
  });

  let startPeriod = match[3] || match[5];
  const end = clockTime(match[4], match[5]);
  if (!match[3] && clockTime(match[2], startPeriod) > end && startPeriod.toUpperCase() === "PM") {
    startPeriod = "AM";
  }
  document.getElementById("startTime").value = clockTime(match[2], startPeriod);
  document.getElementById("endTime").value = end;
}

function openBatch(batch) {
  batchForm.reset();
  document.getElementById("batchError").textContent = "";
  document.getElementById("batchTitle").textContent = "Add New Batch";
  document.getElementById("saveBatchButton").textContent = "Save Batch";
  document.getElementById("batchAction").value = "createBatch";
  document.getElementById("batchId").value = "";
  fillBatchOptions();
  fillSchedule(batch ? batch.schedule_text : "");

  if (batch) {
    document.getElementById("batchTitle").textContent = "Edit Batch";
    document.getElementById("saveBatchButton").textContent = "Save Changes";
    document.getElementById("batchAction").value = "editBatch";
    document.getElementById("batchId").value = batch.id;
    document.getElementById("batchName").value = batch.name;
    document.getElementById("batchCapacity").value = batch.capacity || "";
    document.getElementById("batchFee").value = batch.monthly_fee;
    document.getElementById("batchStatus").value = batch.status;
    selectCurrent("batchCourse", batch.course_id, batch.course_name);
    selectCurrent("batchTeacher", batch.teacher_id, batch.teacher_name);
  }

  batchModal.classList.add("open");
}

// The admin sees a name, but PHP receives the ID as the option value.
function addOption(select, id, name) {
  const option = document.createElement("option");
  option.value = id;
  option.textContent = name;
  select.appendChild(option);
}

function fillBatchOptions() {
  const courseSelect = document.getElementById("batchCourse");
  const teacherSelect = document.getElementById("batchTeacher");

  // Keep only the first option before adding the current list.
  courseSelect.options.length = 1;
  teacherSelect.options.length = 1;

  courses.forEach(function (course) {
    if (course.is_active == 1) {
      addOption(courseSelect, course.id, course.name);
    }
  });

  teachers.forEach(function (teacher) {
    addOption(teacherSelect, teacher.id, teacher.full_name);
  });

  courseSelect.options[0].textContent = courseSelect.length > 1 ? "Select course" : "No active courses";
  teacherSelect.options[0].textContent = teachers.length > 0 ? "Select teacher" : "No active teachers";
}

function selectCurrent(field, id, name) {
  const select = document.getElementById(field);
  select.value = id;

  // An old batch can refer to a course or teacher that is now inactive.
  if (select.value === "") {
    addOption(select, id, name + " (inactive)");
    select.value = id;
  }
}

// Week 9. The browser checks required fields and the fee range.
// Week 12. POST sends the form to PHP for validation and saving.
function saveForm(event) {
  event.preventDefault();

  const form = event.currentTarget;
  const modal = form.closest(".cb-modal");
  const error = form.querySelector(".form-error");
  const saveButton = form.querySelector('button[type="submit"]');

  if (saveButton.disabled) {
    return;
  }

  error.textContent = "";
  message.textContent = "";
  const data = new FormData(form);

  // Keep the form open and prevent another save until PHP replies.
  disableButtons(form, true);

  const xhr = new XMLHttpRequest();
  xhr.open("POST", url, true);
  xhr.timeout = 15000;

  xhr.onload = function () {
    disableButtons(form, false);
    let result;

    try {
      result = JSON.parse(xhr.responseText);
    } catch (parseError) {
      error.textContent = "Could not read the response. Refresh or sign in again.";
      return;
    }

    if (xhr.status !== 200 || !result.success) {
      error.textContent = result.message;
      return;
    }

    modal.classList.remove("open");
    message.className = "";
    message.textContent = result.message;
    loadCoursesAndBatches();
  };

  xhr.onerror = xhr.ontimeout = function () {
    disableButtons(form, false);
    error.textContent = "Save unconfirmed. Refresh before retrying.";
  };

  xhr.send(data);
}

function closeCourse() {
  courseModal.classList.remove("open");
}

function closeBatch() {
  batchModal.classList.remove("open");
}

function openDelete(type, record) {
  document.getElementById("deleteTitle").textContent = "Delete this " + type.toLowerCase() + "?";
  document.getElementById("deleteName").textContent = record.name;
  document.getElementById("deleteId").value = record.id;
  document.getElementById("deleteAction").value = "delete" + type;
  document.getElementById("confirmDelete").textContent = "Delete " + type;
  document.querySelector("#deleteForm .form-error").textContent = "";
  document.getElementById("deleteModal").classList.add("open");
}

document.getElementById("deleteCancel").onclick = function () {
  document.getElementById("deleteModal").classList.remove("open");
};

document.getElementById("deleteForm").onsubmit = saveForm;
courseForm.onsubmit = saveForm;
batchForm.onsubmit = saveForm;

loadCoursesAndBatches(new URLSearchParams(window.location.search).get("editBatch"));
