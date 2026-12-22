const byId = id => document.getElementById(id);
const refresh = byId("refresh-data");
const errorBox = byId("student-error");
const month = byId("attendance-month");
const batch = document.querySelector("#attendance-batch, #results-batch");
let pending;

function showError(message) {
  refresh.disabled = false;
  pending = null;
  errorBox.textContent = message;
  errorBox.hidden = false;
}

function fillBatches(batches) {
  const selected = batch.value;
  batch.replaceChildren(new Option("All batches", "all"));
  for (const item of batches) {
    batch.add(new Option(item.name, item.id));
  }
  batch.value = selected;
  if (batch.selectedIndex < 0) batch.value = "all";
}

// Each page supplies renderPage to display its own records.
function loadPage() {
  if (pending) pending.abort();
  const params = new URLSearchParams({format: "json"});
  if (month) {
    if (!month.validity.valid) {
      showError("Choose a valid month and year.");
      return;
    }
    params.set("month", month.value);
  }

  refresh.disabled = true;
  const xhr = new XMLHttpRequest();
  pending = xhr;
  xhr.open("GET", "?" + params, true);
  xhr.responseType = "json";
  xhr.timeout = 15000;
  xhr.onerror = xhr.ontimeout = function () {
    showError("Could not load student records. Please try again.");
  };
  xhr.onload = function () {
    pending = null;
    refresh.disabled = false;
    const data = xhr.response;
    if (xhr.responseURL.includes("/login.html") || xhr.status === 403) {
      window.location.replace("../login.html?error=unauthorized");
    } else if (!data) {
      xhr.onerror();
    } else if (xhr.status !== 200) {
      showError(data.message);
    } else {
      errorBox.hidden = true;
      const name = data.profile.full_name;
      const words = name.trim().split(/\s+/);
      const last = words.length > 1 ? words[words.length - 1][0] : "";
      document.querySelector(".avatar").textContent = (words[0].charAt(0) + last).toUpperCase();
      document.querySelector(".account-name strong").textContent = name;
      document.querySelector(".account-name small").textContent = "STU-" + data.profile.id;
      if (batch) fillBatches(data.batches);
      renderPage(data);
    }
  };
  xhr.send();
}

function syncPage() {
  if (!document.hidden && !pending && (!month || month.validity.valid)) loadPage();
}

refresh.onclick = loadPage;
document.addEventListener("visibilitychange", syncPage);
window.addEventListener("pageshow", function (event) {
  if (event.persisted) syncPage();
});
setInterval(syncPage, 30000);
