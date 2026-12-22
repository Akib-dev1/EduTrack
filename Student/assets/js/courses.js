const filter = byId("course-filter");
let courses = [];

function capitalize(word) {
  return word.charAt(0).toUpperCase() + word.slice(1);
}

function showCourses() {
  const table = byId("courses-table");
  table.replaceChildren();
  for (const course of courses) {
    if (filter.value !== "all" && filter.value !== course.status) continue;
    const row = byId("course-row").content.querySelector("tr").cloneNode(true);
    row.cells[0].textContent = course.course_name;
    row.querySelector("strong").textContent = course.batch_name;
    if (course.batch_status !== "active") {
      const note = row.cells[1].querySelector("small");
      note.textContent = capitalize(course.batch_status) + " batch";
      note.hidden = false;
    }
    row.cells[2].textContent = course.teacher_name;
    row.cells[3].textContent = course.schedule_text;
    row.cells[4].textContent = course.fee;
    row.cells[5].textContent = course.start + " – " + course.end;
    const status = row.querySelector(".status");
    status.textContent = capitalize(course.status);
    status.classList.add("status-" + course.status);
    row.cells[6].querySelector("small").hidden = course.status !== "active" || !Number(course.on_leave);
    table.appendChild(row);
  }
  const empty = byId("courses-empty");
  empty.hidden = table.rows.length > 0;
  empty.textContent = courses.length ? "No courses match this status." : "You have no course enrollments yet.";
}

function renderPage(data) {
  courses = data.courses;
  showCourses();
}

filter.onchange = showCourses;
loadPage();
