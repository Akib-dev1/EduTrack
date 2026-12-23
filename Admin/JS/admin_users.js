const userCreateBtn = document.querySelector("#create-user-btn");
const createUserModal = document.querySelector("#createUserModal");
const createClose = document.querySelector("#create-close");
const userCancel = document.querySelector("#user-cancel");
const editUserModal = document.querySelector("#editUserModal");
const editCancel = document.querySelector("#edit-cancel");
const editClose = document.querySelector("#edit-close");
const deactivateUserModal = document.querySelector("#deactivateUserModal");
const deactivateCancel = document.querySelector("#deactivate-cancel");
const createUserButton = document.querySelector("#createUserButton");
const saveUserButton = document.querySelector("#saveUserButton");
const deactivateUserButton = document.querySelector("#deactivateUserButton");
const activateUserModal = document.querySelector("#activateUserModal");
const activateCancel = document.querySelector("#activate-cancel");
const activateUserButton = document.querySelector("#activateUserButton");

function validatePassword(password, error) {
  error.textContent = "";
  if (Array.from(password.trim()).length < 6) {
    error.textContent = "Password must be at least 6 characters.";
    return false;
  }
  if (new TextEncoder().encode(password).length > 72) {
    error.textContent = "Password cannot exceed 72 bytes.";
    return false;
  }
  return true;
}

const validateCreateUserForm = () => {
  const form = document.querySelector("#createUserForm");
  const data = new FormData(form);
  const fullName = data.get("fullName").trim();
  const username = data.get("username").trim();
  const phone = data.get("phone").trim();
  const role = data.get("role");
  const password = data.get("password");
  const status = data.get("status");
  const createFullNameErr = document.querySelector("#createFullNameErr");
  const createUsernameErr = document.querySelector("#createUsernameErr");
  const createPhoneErr = document.querySelector("#createPhoneErr");
  const createRoleErr = document.querySelector("#createRoleErr");
  const createPasswordErr = document.querySelector("#createPasswordErr");
  const createStatusErr = document.querySelector("#createStatusErr");

  if (fullName) {
    if (!/^[A-Za-z]+(?:[ .'-][A-Za-z]+)*$/.test(fullName)) {
      createFullNameErr.innerHTML =
        "Full name can only contain letters and spaces.";
      return false;
    }
    createFullNameErr.innerHTML = "";
  } else {
    createFullNameErr.innerHTML = "Full Name field can't be empty!";
    return false;
  }

  if (username) {
    if (!/^[A-Za-z0-9_]{4,20}$/.test(username)) {
      createUsernameErr.innerHTML =
        "Username must be 4-20 characters: letters, numbers or underscore.";
      return false;
    }
    createUsernameErr.innerHTML = "";
  } else {
    createUsernameErr.innerHTML = "Username Field can't be empty!";
    return false;
  }

  if (!/^01[3-9]\d{8}$/.test(phone)) {
    createPhoneErr.innerHTML =
      "Enter a valid 11-digit phone number, like 01712345678.";
    return false;
  }
  createPhoneErr.innerHTML = "";
  if (!role) {
    createRoleErr.innerHTML = "Please select a role.";
    return false;
  }
  createRoleErr.innerHTML = "";

  if (!validatePassword(password, createPasswordErr)) return false;

  if (!status) {
    createStatusErr.innerHTML = "Please select a status.";
    return false;
  }
  createStatusErr.innerHTML = "";
  return true;
};

const validateEditUserForm = () => {
  const form = document.querySelector("#editUserForm");
  const data = new FormData(form);
  const fullName = data.get("fullName").trim();
  const phone = data.get("phone").trim();
  const password = data.get("password");
  const editFullNameErr = document.querySelector("#editFullNameErr");
  const editPhoneErr = document.querySelector("#editPhoneErr");
  if (fullName) {
    if (!/^[A-Za-z]+(?:[ .'-][A-Za-z]+)*$/.test(fullName)) {
      editFullNameErr.innerHTML =
        "Full name can only contain letters and spaces.";
      return false;
    }
    editFullNameErr.innerHTML = "";
  } else {
    editFullNameErr.innerHTML = "Full Name field can't be empty!";
    return false;
  }
  if (!/^01[3-9]\d{8}$/.test(phone)) {
    editPhoneErr.innerHTML =
      "Enter a valid 11-digit phone number, like 01712345678.";
    return false;
  }
  editPhoneErr.innerHTML = "";
  const passwordError = document.querySelector("#editPasswordErr");
  passwordError.textContent = "";
  return password === "" || validatePassword(password, passwordError);
};

// CREATE USER MODAL

userCreateBtn.addEventListener("click", () => {
  document.getElementById("createUserForm").reset();

  createUserModal.querySelectorAll(".error").forEach((error) => {
    error.textContent = "";
  });

  createUserModal.classList.add("um-show");
});

createClose.addEventListener("click", () => {
  createUserModal.classList.remove("um-show");
});

userCancel.addEventListener("click", () => {
  createUserModal.classList.remove("um-show");
});

// EDIT USER MODAL
// USER DIRECTORY ELEMENTS

const byId = (id) => document.getElementById(id);

const tableBody = byId("usersTableBody");

const message = byId("userMessage");

const refresh = byId("refreshUsers");

const searchUser = byId("searchUser");

const roleFilter = byId("roleFilter");

const statusFilter = byId("statusFilter");

const directoryCount = byId("directoryCount");

const usersEmptyState = byId("usersEmptyState");

const clearUserFilters = byId("clearUserFilters");

const endpoint = "admin_users.php?format=json";

let pendingGet;

// REUSABLE AJAX FUNCTION

function request(method, data, done, fail) {
  const xhr = new XMLHttpRequest();

  xhr.open(method, endpoint, true);

  xhr.timeout = 15000;

  xhr.onerror = function () {
    fail();
  };

  xhr.ontimeout = function () {
    fail();
  };

  xhr.onload = function () {
    let result;

    try {
      result = JSON.parse(xhr.responseText);
    } catch (error) {
      fail();

      return;
    }

    if (xhr.status !== 200 || result.success === false) {
      fail(result.message);

      return;
    }

    done(result);
  };

  xhr.send(data);

  return xhr;
}

// FETCH USERS USING AJAX GET

function loadUsers() {
  if (pendingGet) {
    pendingGet.abort();
  }

  refresh.disabled = true;

  directoryCount.textContent = "Loading users...";

  pendingGet = request(
    "GET",

    null,

    function (users) {
      refresh.disabled = false;

      showUsers(users);
    },

    function () {
      refresh.disabled = false;

      directoryCount.textContent = "Refresh failed. Retry or sign in again.";
    },
  );
}

// CAPITALIZE FIRST LETTER

function label(text) {
  return text.charAt(0).toUpperCase() + text.slice(1);
}

// DISPLAY USERS

function showUsers(users) {
  tableBody.replaceChildren();

  users.forEach(function (user) {
    const row = tableBody.insertRow();

    const status = Number(user.is_active) === 1 ? "active" : "inactive";

    const name = user.full_name;

    const role = user.role;

    // STORE DATA FOR SEARCH AND FILTER

    row.dataset.name = name;

    row.dataset.username = user.username;

    row.dataset.role = role;

    row.dataset.status = status;

    // CREATE TABLE STRUCTURE

    row.innerHTML = `
      <td>
        <div class="name-box">
          <span class="user-avatar"></span>
          <span class="full-name"></span>
        </div>
      </td>

      <td class="username-text"></td>

      <td class="phone-text"></td>

      <td>
        <span class="role"></span>
      </td>

      <td>
        <span class="status"></span>
      </td>

      <td>
        <div class="action-box">
          <button type="button" class="edit-btn">
            Edit
          </button>
        </div>
      </td>
    `;

    // GENERATE INITIALS

    const words = name.trim().split(/\s+/);

    let initials = words[0].charAt(0);

    if (words.length > 1) {
      initials += words[words.length - 1].charAt(0);
    }

    // USER AVATAR

    const avatar = row.querySelector(".user-avatar");

    avatar.textContent = initials.toUpperCase();

    avatar.classList.add(status === "active" ? role : "inactive");

    // USER INFORMATION

    row.querySelector(".full-name").textContent = name;

    row.querySelector(".username-text").textContent = user.username;

    row.querySelector(".phone-text").textContent = user.phone;

    // ROLE BADGE

    const roleBadge = row.querySelector(".role");

    roleBadge.classList.add(role);

    roleBadge.textContent = label(role);

    // STATUS BADGE

    const statusBadge = row.querySelector(".status");

    statusBadge.classList.add(status);

    statusBadge.textContent = label(status);

    // EDIT USER MODAL

    const editButton = row.querySelector(".edit-btn");

    editButton.addEventListener("click", function () {
      byId("editUserId").value = user.id;

      byId("editFullName").value = user.full_name;

      byId("editUsername").value = user.username;

      byId("editPhone").value = user.phone;

      byId("editPassword").value = "";

      byId("editRole").value = user.role;

      editUserModal.querySelectorAll(".error").forEach(function (error) {
        error.textContent = "";
      });

      editUserModal.classList.add("um-show");
    });

    // PREVENT SELF-DEACTIVATION

    if (String(user.id) === tableBody.dataset.self) {
      return;
    }

    // ACTIVATE AND DEACTIVATE BUTTON

    const action = status === "active" ? "deactivate" : "activate";

    const button = document.createElement("button");

    button.type = "button";

    button.className = action;

    button.textContent = label(action);

    button.addEventListener("click", function () {
      byId(action + "UserId").value = user.id;

      byId(action + "UserName").textContent = user.full_name;

      byId(action + "UserModal").classList.add("um-show");
    });

    const deleteButton = document.createElement("button");
    deleteButton.type = "button";
    deleteButton.className = "delete-user";
    deleteButton.textContent = "Delete";
    deleteButton.onclick = function () {
      byId("deleteUserId").value = user.id;
      byId("deleteUserName").textContent = user.full_name + " (" + user.username + ")";
      byId("deleteUserModal").classList.add("um-show");
    };

    row.querySelector(".action-box").append(button, deleteButton);
  });

  filterUsers();
}

// EDIT USER MODAL CLOSE

function closeEditModal() {
  byId("editPassword").value = "";
  editUserModal.classList.remove("um-show");
}

editCancel.addEventListener("click", closeEditModal);
editClose.addEventListener("click", closeEditModal);

// ACTIVATE USER MODAL CLOSE

activateCancel.addEventListener("click", function () {
  activateUserModal.classList.remove("um-show");
});

// DEACTIVATE USER MODAL CLOSE

deactivateCancel.addEventListener("click", function () {
  deactivateUserModal.classList.remove("um-show");
});

byId("delete-cancel").onclick = function () {
  byId("deleteUserModal").classList.remove("um-show");
};

// AJAX POST FOR ALL USER FORMS

document.querySelectorAll(".um-modal form").forEach(function (form) {
  const modal = form.closest(".um-modal");

  const error = document.createElement("p");

  error.className = "error";

  error.setAttribute("role", "alert");

  form.querySelector(".um-modal-footer").before(error);

  let saving = false;

  // FORM SUBMISSION

  form.addEventListener("submit", function (event) {
    if (event.defaultPrevented || saving) {
      event.preventDefault();

      return;
    }

    event.preventDefault();

    const data = new FormData(form);

    error.textContent = "";

    message.textContent = "";

    saving = true;

    // DISABLE BUTTONS DURING REQUEST

    const buttons = form.querySelectorAll("button");

    buttons.forEach(function (button) {
      button.disabled = true;
    });

    // ENABLE BUTTONS AFTER REQUEST

    function unlock() {
      saving = false;

      buttons.forEach(function (button) {
        button.disabled = false;
      });
    }

    // SEND POST REQUEST

    request(
      "POST",

      data,

      function (result) {
        unlock();

        modal.classList.remove("um-show");

        form.reset();

        message.textContent = result.message;

        loadUsers();
      },

      function (reason) {
        unlock();

        error.textContent =
          reason || "Save unconfirmed. Refresh the list before retrying.";
      },
    );
  });

  // CLEAR SERVER ERRORS WHEN MODAL CLOSES

  form.querySelectorAll('button[type="button"]').forEach(function (button) {
    button.addEventListener("click", function () {
      error.textContent = "";
    });
  });
});

// SEARCH AND FILTER

function filterUsers() {
  const search = searchUser.value.trim().toLowerCase();

  const selectedRole = roleFilter.value;

  const selectedStatus = statusFilter.value;

  const userRows = tableBody.querySelectorAll("tr");

  let count = 0;

  userRows.forEach(function (row) {
    const name = row.dataset.name.toLowerCase();

    const username = row.dataset.username.toLowerCase();

    const role = row.dataset.role;

    const status = row.dataset.status;

    const matchSearch = name.includes(search) || username.includes(search);

    const matchRole = selectedRole === "" || role === selectedRole;

    const matchStatus = selectedStatus === "" || status === selectedStatus;

    if (matchSearch && matchRole && matchStatus) {
      row.style.display = "";

      count++;
    } else {
      row.style.display = "none";
    }
  });

  directoryCount.textContent = "Showing " + count + " directory records";

  if (count === 0) {
    usersEmptyState.classList.remove("um-hidden");
  } else {
    usersEmptyState.classList.add("um-hidden");
  }
}

// SEARCH AND FILTER EVENTS

searchUser.addEventListener("input", filterUsers);

roleFilter.addEventListener("change", filterUsers);

statusFilter.addEventListener("change", filterUsers);

// CLEAR FILTERS

clearUserFilters.addEventListener("click", function () {
  searchUser.value = "";

  roleFilter.value = "";

  statusFilter.value = "";

  filterUsers();
});

// MANUAL REFRESH

refresh.addEventListener("click", loadUsers);

// INITIAL DATA FETCH

loadUsers();
