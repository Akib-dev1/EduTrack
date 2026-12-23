const batch = byId("batchSelect");
const search = byId("studentSearch");
const pages = byId("pages");
const perPage = 8;
let students = [];
let currentPage = 1;

function showStudents(page) {
  const term = search.value.trim().toLowerCase();
  const matches = students.filter(function (student) {
    const text = student.full_name + " STU-" + student.student_id + " " + student.phone;
    return (!batch.value || String(student.batch_id) === batch.value) && text.toLowerCase().includes(term);
  });
  const count = matches.length;
  const pageCount = Math.ceil(count / perPage);
  currentPage = Math.max(1, Math.min(page, pageCount));
  const start = (currentPage - 1) * perPage;
  const end = Math.min(start + perPage, count);

  const table = byId("studentRows");
  table.replaceChildren();
  for (const student of matches.slice(start, end)) {
    const row = studentRow(student);
    row.querySelector(".phone").textContent = student.phone;
    row.querySelector(".batch-name").textContent = student.batch_name;
    row.querySelector(".start").textContent = displayDate(student.start_month, true);
    row.querySelector(".end").textContent = student.end_month ? displayDate(student.end_month, true) : "Ongoing";
    const badge = row.querySelector(".badge");
    badge.textContent = student.status;
    badge.classList.add(student.status === "On leave" ? "leave" : student.status.toLowerCase());
    table.appendChild(row);
  }
  byId("resultText").textContent = count
    ? "Showing " + (start + 1) + "–" + end + " of " + count + " enrollments"
    : "No students found.";

  pages.replaceChildren();
  if (pageCount <= 1) return;
  for (let i = 1; i <= pageCount; i++) {
    const button = document.createElement("button");
    button.textContent = i;
    if (i === currentPage) button.className = "active";
    button.onclick = function () { showStudents(i); };
    pages.appendChild(button);
  }
}

function renderPage(data, params) {
  students = data.students;
  fillBatches(batch, data.batches, params.get("batch"));
  showStudents(currentPage);
}

batch.onchange = function () {
  currentPage = 1;
  changeSelection(batch.value ? {batch: batch.value} : {});
};
search.oninput = function () { showStudents(1); };
startPage();
