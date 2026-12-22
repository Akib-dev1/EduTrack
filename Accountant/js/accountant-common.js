const byId = id => document.getElementById(id);
const refresh = byId("refresh-data");
const loadError = byId("load-error");
const monthSelector = document.querySelector("#billing-month, #due-month");
let pending;
let saving = false;

function requestJson(url, form, success, failure) {
  const request = new XMLHttpRequest();
  request.open(form ? "POST" : "GET", url, true);
  request.responseType = "json";
  request.timeout = 20000;
  request.onload = function () {
    if (request.responseURL.includes("/login.html") || (request.status === 403 && !request.response)) {
      window.location.replace("../login.html?error=unauthorized");
    } else if (request.status === 200 && request.response) {
      success(request.response);
    } else if (request.response && request.response.message) {
      failure(request.response.message);
    } else {
      request.onerror();
    }
  };
  request.onerror = request.ontimeout = function () {
    failure(form ? "Could not confirm the save. Check payment history before trying again."
                 : "Could not load the records. Please try again.");
  };
  request.send(form ? new FormData(form) : null);
  return request;
}

function updateAddress(params) {
  const query = new URLSearchParams(params).toString();
  history.replaceState(null, "", location.pathname + (query ? "?" + query : ""));
}

function studentCell(cell, row) {
  cell.textContent = row.full_name;
  const code = document.createElement("small");
  code.textContent = "STU-" + row.student_id;
  cell.appendChild(code);
}

// Each finance page renders its own JSON response.
function loadPage(background = false) {
  if (saving) return;
  if (pending) pending.abort();
  const params = new URLSearchParams({format: "json"});
  if (monthSelector) params.set("month", monthSelector.value);
  refresh.disabled = true;
  pending = requestJson("?" + params, null, function (data) {
    pending = null;
    refresh.disabled = false;
    if (background && document.querySelector("dialog[open]")) return;
    loadError.textContent = "";
    renderPage(data);
  }, function (error) {
    pending = null;
    refresh.disabled = false;
    if (monthSelector) monthSelector.value = monthSelector.defaultValue;
    loadError.textContent = error;
  });
}

function savePayment(form, onSaved) {
  const submit = form.querySelector('[type="submit"]');
  if (saving || submit.disabled) return;
  if (pending) pending.abort();
  pending = null;
  saving = true;
  refresh.disabled = true;
  byId("message").textContent = "";
  document.querySelector(".message.success").textContent = "";
  const fields = form.querySelectorAll(":is(input, select, button):enabled");
  function finish() {
    saving = false;
    refresh.disabled = false;
    fields.forEach(field => field.disabled = false);
  }

  // FormData must be read before disabling the inputs.
  requestJson(form.action, form, function (result) {
    finish();
    form.elements.token.value = result.token;
    document.querySelector(".message.success").textContent = result.message;
    onSaved();
    loadPage();
  }, function (error) {
    finish();
    byId("message").textContent = error;
  });
  fields.forEach(field => field.disabled = true);
}

function syncPage() {
  if (document.hidden || pending || saving || document.querySelector("dialog[open]")) return;
  if (monthSelector && !monthSelector.validity.valid) return;
  loadPage(true);
}

if (refresh) {
  refresh.onclick = function () { loadPage(); };
  document.addEventListener("visibilitychange", syncPage);
  window.addEventListener("pageshow", function (event) {
    if (event.persisted) syncPage();
  });
  setInterval(syncPage, 30000);
}
