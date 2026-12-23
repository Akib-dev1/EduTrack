let results = [];

function showResults() {
  const table = byId("results-table");
  table.replaceChildren();
  for (const exam of results) {
    if (batch.value !== "all" && batch.value !== String(exam.batch_id)) continue;
    const row = table.insertRow();
    row.insertCell().textContent = exam.title;
    row.insertCell().textContent = exam.batch_name;
    row.insertCell().textContent = exam.exam_date;
    if (exam.obtained_marks === null) {
      row.insertCell().textContent = "Not entered";
      row.insertCell().textContent = "--";
    } else {
      row.insertCell().textContent = exam.obtained_marks + " / " + exam.total_marks;
      row.insertCell().textContent = (exam.obtained_marks * 100 / exam.total_marks).toFixed(1) + "%";
    }
  }
  const empty = byId("results-empty");
  empty.hidden = table.rows.length > 0;
  empty.textContent = results.length ? "No exams for this batch." : "No exams for your enrollment periods yet.";
}

function renderPage(data) {
  results = data.results;
  showResults();
}

batch.onchange = showResults;
byId("reset-results").onclick = function () {
  batch.value = "all";
  showResults();
};
loadPage();
