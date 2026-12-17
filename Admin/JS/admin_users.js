const userCreateBtn = document.querySelector("#create-user-btn");
const createUserModal = document.querySelector("#createUserModal");
const createClose = document.querySelector("#create-close");
const userCancel = document.querySelector("#user-cancel");
const editUserModal = document.querySelector("#editUserModal");
const editBtn = document.querySelectorAll(".edit-btn");
const editCancel = document.querySelector("#edit-cancel");
const editClose = document.querySelector("#edit-close");
const deactivateBtn = document.querySelectorAll(".deactivate");
const deactivateUserModal = document.querySelector("#deactivateUserModal");
const deactivateCancel = document.querySelector("#deactivate-cancel");
const createUserButton = document.querySelector("#createUserButton");
const saveUserButton = document.querySelector("#saveUserButton");
const deactivateUserButton = document.querySelector("#deactivateUserButton");
const activateUserModal = document.querySelector("#activateUserModal");
const activateBtn = document.querySelectorAll(".activate");
const activateCancel = document.querySelector("#activate-cancel");
const activateUserButton = document.querySelector("#activateUserButton");

const validateCreateUserForm = () => {
  const form = document.querySelector("#createUserForm");
  const data = new FormData(form);
  const fullName = data.get("fullName").trim();
  const username = data.get("username").trim();
  const phone = data.get("phone").trim();
  const role = data.get("role");
  const password = data.get("password").trim();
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

  if (password.length < 6) {
    createPasswordErr.innerHTML = "Password must be at least 6 characters.";
    return false;
  }
  createPasswordErr.innerHTML = "";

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
  return true;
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

editBtn.forEach((button) => {
  button.addEventListener("click", () => {
    const row = button.closest("tr");

    document.getElementById("editUserId").value = row.dataset.id;

    document.getElementById("editFullName").value = row.dataset.name;

    document.getElementById("editPhone").value = row.dataset.phone;

    document.getElementById("editUsername").value = row.dataset.username;

    document.getElementById("editRole").value = row.dataset.role;

    editUserModal.querySelectorAll(".error").forEach((error) => {
      error.textContent = "";
    });

    editUserModal.classList.add("um-show");
  });
});

editCancel.addEventListener("click", () => {
  editUserModal.classList.remove("um-show");
});

editClose.addEventListener("click", () => {
  editUserModal.classList.remove("um-show");
});

// DEACTIVATE USER MODAL

deactivateBtn.forEach((button) => {
  button.addEventListener("click", () => {
    const row = button.closest("tr");

    document.getElementById("deactivateUserId").value = row.dataset.id;

    document.getElementById("deactivateUserName").textContent =
      row.dataset.name;

    deactivateUserModal.classList.add("um-show");
  });
});

deactivateCancel.addEventListener("click", () => {
  deactivateUserModal.classList.remove("um-show");
});

// ACTIVATE USER MODAL

activateBtn.forEach((button) => {
  button.addEventListener("click", () => {
    const row = button.closest("tr");

    document.getElementById("activateUserId").value = row.dataset.id;

    document.getElementById("activateUserName").textContent = row.dataset.name;

    activateUserModal.classList.add("um-show");
  });
});

activateCancel.addEventListener("click", () => {
  activateUserModal.classList.remove("um-show");
});

// SEARCH AND FILTER

const searchUser = document.getElementById("searchUser");

const roleFilter = document.getElementById("roleFilter");

const statusFilter = document.getElementById("statusFilter");

const directoryCount = document.getElementById("directoryCount");

const usersEmptyState = document.getElementById("usersEmptyState");

const clearUserFilters = document.getElementById("clearUserFilters");

const userRows = document.querySelectorAll("#usersTableBody tr");

function filterUsers() {
  const search = searchUser.value.trim().toLowerCase();

  const selectedRole = roleFilter.value;

  const selectedStatus = statusFilter.value;

  let count = 0;

  userRows.forEach((row) => {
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

searchUser.addEventListener("input", filterUsers);

roleFilter.addEventListener("change", filterUsers);

statusFilter.addEventListener("change", filterUsers);

clearUserFilters.addEventListener("click", () => {
  searchUser.value = "";

  roleFilter.value = "";

  statusFilter.value = "";

  filterUsers();
});

filterUsers();
