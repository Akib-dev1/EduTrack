const search = document.getElementById("batchSearch");
const statusFilter = document.getElementById("batchStatus");

function filterBatches() {
  const term = search.value.toLowerCase().trim();
  let count = 0;
  for (const card of document.querySelectorAll(".batch-card")) {
    const name = card.querySelector("h3").textContent;
    const course = card.querySelector(".tag").textContent;
    const matches = (name + " " + course).toLowerCase().includes(term);
    card.hidden = !matches || (statusFilter.value && statusFilter.value !== card.dataset.status);
    if (!card.hidden) count++;
  }
  document.getElementById("noBatches").hidden = count > 0;
}

search.oninput = filterBatches;
statusFilter.onchange = filterBatches;
function renderPage(data) {
  const totals = document.querySelectorAll(".stat-value");
  totals[0].textContent = data.batches.length;
  totals[1].textContent = data.students;
  totals[2].textContent = data.classes ?? "—";
  document.querySelector(".stat-foot").textContent = data.active + " active";
  totals[2].nextElementSibling.textContent = data.classes === null
    ? "Check the schedules below" : "Weekly sessions in active batches";

  const grid = byId("batchGrid");
  grid.replaceChildren();
  for (const batch of data.batches) {
    const card = byId("batchCard").content.querySelector("article").cloneNode(true);
    card.dataset.status = batch.status;
    card.querySelector("h3").textContent = batch.name;
    card.querySelector(".tag").textContent = batch.course_name;
    const badge = card.querySelector(".status");
    badge.textContent = batch.status.charAt(0).toUpperCase() + batch.status.slice(1);
    badge.classList.add(batch.status);
    card.querySelector(".schedule").textContent = batch.schedule_text;
    const room = card.querySelector(".room");
    if (batch.room) room.append(batch.room);
    else room.hidden = true;

    const link = card.querySelector(".enrolled");
    link.href = "students.php?batch=" + batch.id;
    link.append((data.counts[batch.id] || 0) + " enrolled this month");
    if (batch.capacity) link.append(" · Capacity " + batch.capacity);
    card.querySelector(".primary").href = "attendance.php?batch=" + batch.id;
    card.querySelector(".secondary").href = "exam-marks.php?batch=" + batch.id;
    grid.appendChild(card);
  }
  byId("noBatches").textContent = data.batches.length
    ? "No batches match your search." : "No batches are assigned to you yet.";
  filterBatches();
}

startPage();

