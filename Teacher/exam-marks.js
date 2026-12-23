const batch = byId("examBatch");
const exam = byId("examSelect");
const modal = byId("examModal");
const createForm = byId("examForm");
const panel = byId("marksPanel");
const empty = byId("marksEmpty");
const table = byId("marksRows");

function updateProgress() {
  let entered = 0;
  for (const input of table.querySelectorAll(".mark-input")) {
    let percent = "—";
    if (input.value !== "" && input.validity.valid) {
      percent = (input.valueAsNumber * 100 / Number(input.max)).toFixed(1) + "%";
      entered++;
    }
    input.closest("tr").querySelector(".percentage").textContent = percent;
  }
  byId("marksProgress").textContent = entered + " of " + table.rows.length + " marks entered";
}

function renderPage(data, params) {
  fillBatches(batch, data.batches, params.get("batch"));
  if (!modal.open) fillBatches(byId("newBatch"), data.batches, batch.value);
  byId("newExam").disabled = !data.batches.length;
  exam.disabled = !data.exams.length;
  const prompt = batch.value && exam.disabled ? "No exams yet" : "Select exam";
  exam.replaceChildren(new Option(prompt, ""));
  for (const item of data.exams) {
    exam.add(new Option(item.title + " (" + displayDate(item.exam_date) + ")", item.id));
  }
  exam.value = params.get("exam") || "";

  table.replaceChildren();
  panel.hidden = !data.rows.length;
  empty.hidden = !panel.hidden;
  panel.querySelector(".error-box").classList.remove("show");
  if (!data.batches.length) empty.textContent = "No batches are assigned to you yet.";
  else if (exam.value) empty.textContent = "No students were enrolled in this batch on the exam date.";
  else if (batch.value && exam.disabled) empty.textContent = "Create the first exam for this batch.";
  else empty.textContent = "Choose a batch and exam to enter marks.";
  if (panel.hidden) return;

  const selected = data.exams.find(item => String(item.id) === exam.value);
  panel.elements.batch.value = batch.value;
  panel.elements.exam.value = exam.value;
  byId("examTitle").textContent = selected.title + " · " + selected.total_marks + " marks";
  byId("exportMarks").href = "exam-marks.php?batch=" + batch.value + "&exam=" + exam.value + "&csv=1";
  for (const student of data.rows) {
    const row = studentRow(student);
    const input = row.querySelector(".mark-input");
    input.name = "marks[" + student.student_id + "]";
    input.setAttribute("aria-label", "Marks for " + student.full_name);
    input.max = selected.total_marks;
    input.defaultValue = student.obtained_marks ?? "";
    table.appendChild(row);
  }
  updateProgress();
}

batch.onchange = function () {
  if (!allowChange()) {
    batch.value = panel.elements.batch.value;
    return;
  }
  exam.disabled = true;
  changeSelection(batch.value ? {batch: batch.value} : {});
};
exam.onchange = function () {
  if (!allowChange()) {
    exam.value = panel.elements.exam.value;
    return;
  }
  const params = {batch: batch.value};
  if (exam.value) params.exam = exam.value;
  changeSelection(params);
};

byId("newExam").onclick = function () {
  createForm.reset();
  byId("newBatch").value = batch.value;
  modal.querySelector(".error-box").classList.remove("show");
  modal.showModal();
};
byId("closeExam").onclick = byId("cancelExam").onclick = function () {
  modal.close();
};
createForm.onsubmit = function (event) {
  event.preventDefault();
  if (dirty && !confirm("Creating this exam will discard unsaved marks. Continue?")) return;
  saveForm(createForm);
};

panel.oninput = updateProgress;
panel.onsubmit = function (event) {
  event.preventDefault();
  let clearing = 0;
  for (const input of table.querySelectorAll(".mark-input")) {
    if (input.defaultValue !== "" && input.value === "") clearing++;
  }
  if (clearing && !confirm("Clear " + clearing + " saved score(s)? Students will see Not entered.")) return;
  panel.elements.clear.value = clearing ? "yes" : "";
  saveForm(panel);
};
startPage();
