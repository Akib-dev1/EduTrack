const byId = id => document.getElementById(id);
const refresh = byId("refreshData");
const message = byId("teacherMessage");
let pendingGet;
let saving = false;
let dirty = false;

function notifyTeacher(text, failed = false) {
  message.textContent = text;
  message.className = failed ? "empty request-error" : "success";
  message.hidden = !text;
}

// Use the same PHP page for reading JSON and submitting a form.
function request(method, url, data, done, fail) {
  const xhr = new XMLHttpRequest();
  xhr.open(method, url, true);
  xhr.responseType = "json";
  xhr.timeout = 15000;
  xhr.onerror = xhr.ontimeout = function () {
    fail(method === "POST" ? "Save unconfirmed. Check the records before trying again."
                           : "Could not load the records. Please try again.");
  };
  xhr.onload = function () {
    if (xhr.responseURL.includes("/login.html")) {
      window.location.replace("../login.html?error=unauthorized");
    } else if (!xhr.response) {
      xhr.onerror();
    } else if (xhr.status !== 200) {
      fail(xhr.response.message, xhr.status);
    } else {
      done(xhr.response);
    }
  };
  xhr.send(data);
  return xhr;
}

// Each page supplies its own renderPage function.
function loadPage(background = false) {
  if (saving) return;
  if (pendingGet) pendingGet.abort();
  if (!background && message.classList.contains("request-error")) notifyTeacher("");
  const params = new URLSearchParams(location.search);
  params.set("format", "json");
  refresh.disabled = true;

  function finish() {
    pendingGet = null;
    refresh.disabled = false;
  }

  pendingGet = request("GET", "?" + params, null, function (data) {
    finish();
    if (dirty || (background && editing())) return;
    if (background && message.classList.contains("request-error")) notifyTeacher("");
    renderPage(data, params);
  }, function (error, status) {
    finish();
    if (dirty || (background && editing())) return;
    // A bookmarked batch or exam may no longer be available.
    if ((status === 403 || status === 422) && location.search) changeSelection({});
    notifyTeacher(error, true);
  });
}

function editing() {
  return dirty || document.querySelector("dialog[open], .save-form :focus");
}

function allowChange() {
  if (saving) return false;
  if (dirty && !confirm("Discard unsaved changes?")) return false;
  dirty = false;
  return true;
}

// Keep the selected class in the address bar without navigating away.
function changeSelection(params) {
  const query = new URLSearchParams(params).toString();
  history.replaceState(null, "", location.pathname + (query ? "?" + query : ""));
  notifyTeacher("");
  const panel = document.querySelector(".panel.save-form");
  if (panel) panel.hidden = true;
  loadPage();
}

function saveForm(form) {
  if (saving) return;
  if (pendingGet) {
    pendingGet.abort();
    pendingGet = null;
    refresh.disabled = false;
  }
  const error = form.querySelector(".error-box");
  const data = new FormData(form);
  saving = true;
  error.classList.remove("show");
  notifyTeacher("");

  const fields = document.querySelectorAll(".content :is(input, select, button):enabled");
  fields.forEach(field => field.disabled = true);
  request("POST", form.getAttribute("action") + "?format=json", data, function (result) {
    saving = false;
    dirty = false;
    fields.forEach(field => field.disabled = false);
    const dialog = form.closest("dialog");
    if (dialog) dialog.close();
    document.querySelector(".panel.save-form").hidden = true;
    history.replaceState(null, "", result.location);
    notifyTeacher(result.message);
    loadPage();
  }, function (reason) {
    saving = false;
    fields.forEach(field => field.disabled = false);
    error.textContent = reason;
    error.classList.add("show");
  });
}

function fillBatches(select, batches, selected) {
  const prompt = select.id === "batchSelect" ? "All assigned batches" : "Select batch";
  select.replaceChildren(new Option(prompt, ""));
  for (const batch of batches) {
    let label = batch.name + " (" + batch.course_name + ")";
    if (batch.status !== "active") label += " · " + batch.status;
    select.add(new Option(label, batch.id));
  }
  select.value = selected || "";
}

function studentRow(student) {
  const row = byId("studentRow").content.querySelector("tr").cloneNode(true);
  const words = student.full_name.trim().split(/\s+/);
  let initials = words[0].charAt(0);
  if (words.length > 1) initials += words[words.length - 1].charAt(0);
  row.querySelector(".mini-avatar").textContent = initials.toUpperCase();
  row.querySelector(".student-id").textContent = "STU-" + student.student_id;
  row.querySelector(".student-name").textContent = student.full_name;
  const leave = row.querySelector("small");
  if (leave) leave.hidden = !Number(student.on_leave);
  return row;
}

function displayDate(date, monthOnly = false) {
  const options = { month: "short", year: "numeric" };
  if (!monthOnly) options.day = "2-digit";
  return new Date(date + "T00:00:00").toLocaleDateString("en-GB", options);
}

function startPage() {
  const panel = document.querySelector(".panel.save-form");
  if (panel) {
    panel.addEventListener("input", function () {
      dirty = true;
      notifyTeacher("");
    });
  }
  if (refresh.type === "button") {
    refresh.onclick = function () {
      if (allowChange()) loadPage();
    };
  }
  // Pick up changes from Admin when returning to this tab, or while viewing it.
  function sync() {
    if (!document.hidden && !pendingGet && !saving && !editing()) loadPage(true);
  }
  document.addEventListener("visibilitychange", sync);
  window.addEventListener("pageshow", function (event) {
    if (event.persisted) sync();
  });
  setInterval(sync, 30000);
  loadPage();
}
