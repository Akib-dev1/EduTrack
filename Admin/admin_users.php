<?php

require_once __DIR__ . "/Controller/UserController.php";

?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin | User Management</title>
  <link rel="stylesheet" href="CSS/admin.css" />
  <link rel="stylesheet" href="CSS/admin_users.css" />
  <script
    src="https://kit.fontawesome.com/2f2e6479ad.js"
    crossorigin="anonymous"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap"
    rel="stylesheet" />
  <link rel="shortcut icon" href="../assets/logo.png" type="image/x-icon" />
</head>

<body class="full-site">
  <nav id="sidebar">
    <div class="sidebar-top">
      <div class="logo-box">
        <div class="logo"><i class="fa-brands fa-leanpub"></i></div>
        <div class="logo-text">
          <h4>EduTrack</h4>
          <p>Academic Portal</p>
        </div>
      </div>
      <div class="nav-links">
        <h4>Menu</h4>
        <div class="links">
          <a href="admin_dashboard.php"><i class="fa-solid fa-table-cells-large"></i> Dashboard</a>
        </div>
        <div class="links active">
          <a href="admin_users.php"><i class="fa-solid fa-users"></i>User Management</a>
        </div>
        <div class="links">
          <a href="admin_courses-batches.php"><i class="fa-solid fa-book-open"></i>Courses & Batches</a>
        </div>
        <div class="links">
          <a href="admin_studentEnroll.php"><i class="fa-solid fa-user-check"></i>Student Enrollment</a>
        </div>
      </div>
    </div>
    <div class="sidebar-bottom">
      <form action="../Controller/LogoutController.php"
        method="POST">
        <button type="submit">
          <i class="fa-solid fa-arrow-right-from-bracket"></i>
          Sign Out
        </button>
      </form>
    </div>
  </nav>
  <div class="main-content">
    <header>
      <h4>Operations / <span>User Management</span></h4>
      <div class="user-box">
        <div class="user-logo">AU</div>
        <div class="logo-text">
          <h4><?php echo htmlspecialchars($_SESSION["full_name"]); ?></h4>
          <p>Main Campus</p>
        </div>
      </div>
    </header>
    <!-- Main Page -->
    <div class="content">
      <div class="page-top">
        <div class="page-text">
          <h3 class="heading">User Management</h3>
          <p>
            Manage student, faculty, and administrative staff accounts,
            permissions, and directory status.
          </p>
        </div>
        <button id="create-user-btn">
          <i class="fa-solid fa-plus"></i>Create User
        </button>
      </div>
      <?php if ($success != "") { ?>

        <p style="color: green; margin-bottom: 15px;">
          <?= htmlspecialchars($success) ?>
        </p>

      <?php } ?>


      <?php if ($error != "") { ?>

        <p style="color: red; margin-bottom: 15px;">
          <?= htmlspecialchars($error) ?>
        </p>

      <?php } ?>
      <!-- Directory Filters -->
      <div class="filter-box">
        <div class="search-box">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input
            type="search"
            id="searchUser"
            placeholder="Search by name or username" />
        </div>
        <select id="roleFilter">
          <option value="">All Roles</option>
          <option value="student">Student</option>
          <option value="teacher">Teacher</option>
          <option value="accountant">Accountant</option>
          <option value="admin">Admin</option>
        </select>
        <select id="statusFilter">
          <option value="">All Statuses</option>
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>
        <p class="directory-text" id="directoryCount">
          Showing <?= count($users) ?> directory records
        </p>
      </div>

      <!-- Users Table -->
      <div class="users-box">
        <div class="table-box">
          <table class="users-table">
            <thead>
              <tr>
                <th scope="col">Full Name</th>
                <th scope="col">Username</th>
                <th scope="col">Phone</th>
                <th scope="col">Role</th>
                <th scope="col">Status</th>
                <th scope="col" class="action-heading">Actions</th>
              </tr>
            </thead>
            <tbody id="usersTableBody">
              <?php foreach ($users as $user) { ?>
                <?php
                $status = $user["is_active"] == 1
                  ? "active"
                  : "inactive";
                $avatarClass = $user["is_active"] == 1
                  ? $user["role"]
                  : "inactive";
                ?>
                <tr
                  data-id="<?= $user["id"] ?>"
                  data-name="<?= htmlspecialchars($user["full_name"]) ?>"
                  data-username="<?= htmlspecialchars($user["username"]) ?>"
                  data-phone="<?= htmlspecialchars($user["phone"]) ?>"
                  data-role="<?= htmlspecialchars($user["role"]) ?>"
                  data-status="<?= $status ?>">
                  <td>
                    <div class="name-box">
                      <span class="user-avatar <?= htmlspecialchars($avatarClass) ?>">
                        <?= htmlspecialchars(getInitials($user["full_name"])) ?>
                      </span>
                      <span>
                        <?= htmlspecialchars($user["full_name"]) ?>
                      </span>
                    </div>
                  </td>
                  <td class="username-text">
                    <?= htmlspecialchars($user["username"]) ?>
                  </td>
                  <td class="phone-text">
                    <?= htmlspecialchars($user["phone"]) ?>
                  </td>
                  <td>
                    <span class="role <?= htmlspecialchars($user["role"]) ?>">
                      <?= htmlspecialchars(ucfirst($user["role"])) ?>
                    </span>
                  </td>
                  <td>
                    <span class="status <?= $status ?>">
                      <?= ucfirst($status) ?>
                    </span>
                  </td>
                  <td>
                    <div class="action-box">
                      <button type="button" class="edit-btn">
                        Edit
                      </button>
                      <?php if ($user["id"] != $_SESSION["user_id"]) { ?>
                        <?php if ($user["is_active"] == 1) { ?>
                          <button
                            type="button"
                            class="deactivate">
                            Deactivate
                          </button>
                        <?php } else { ?>
                          <button
                            type="button"
                            class="activate">
                            Activate
                          </button>
                        <?php } ?>
                      <?php } ?>
                    </div>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
        <!-- Empty Table Design -->
        <div id="usersEmptyState" class="um-empty-state um-hidden">
          <div class="um-empty-icon">
            <i class="fa-solid fa-magnifying-glass"></i>
          </div>

          <h3 id="usersEmptyTitle" class="um-empty-title">
            No users match your search
          </h3>

          <p id="usersEmptyDescription" class="um-empty-description">
            Try changing your search or clearing your filters.
          </p>

          <button
            id="clearUserFilters"
            type="button"
            class="um-button um-button-light">
            Clear All Filters
          </button>
        </div>
      </div>
    </div>
  </div>
  <!-- CREATE USER MODAL -->
  <div id="createUserModal" class="um-modal">
    <form
      id="createUserForm"
      class="um-modal-box"
      method="POST"
      action="admin_users.php"
      onsubmit="return validateCreateUserForm();">

      <input
        type="hidden"
        name="action"
        value="create" />

      <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>" />
      <div class="um-modal-top">
        <h3>Create New User</h3>

        <button type="button" id="create-close" class="um-close">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <div class="um-modal-body">
        <div class="um-field">
          <label for="createFullName">Full Name</label>
          <input
            id="createFullName"
            name="fullName"
            type="text"
            placeholder="Enter full name"
            required />
          <p class="error" id="createFullNameErr"></p>
        </div>

        <div class="um-field">
          <label for="createUsername">Username</label>
          <input
            id="createUsername"
            name="username"
            type="text"
            placeholder="Enter username"
            required />
          <p class="error" id="createUsernameErr"></p>
        </div>

        <div class="um-field-row">
          <div class="um-field">
            <label for="createPhone">Phone Number</label>
            <input
              id="createPhone"
              name="phone"
              type="tel"
              placeholder="01712-998877"
              required />
            <p class="error" id="createPhoneErr"></p>
          </div>

          <div class="um-field">
            <label for="createRole">Role</label>
            <select id="createRole" name="role" required>

              <option value="" selected disabled>
                Select Role
              </option>

              <option value="student">Student</option>
              <option value="teacher">Teacher</option>
              <option value="accountant">Accountant</option>
              <option value="admin">Admin</option>

            </select>
            <p class="error" id="createRoleErr"></p>
          </div>
        </div>

        <div class="um-field">
          <label for="createPassword">Initial Password</label>
          <input
            id="createPassword"
            name="password"
            type="password"
            placeholder="Enter initial password"
            autocomplete="new-password"
            required />
          <p class="error" id="createPasswordErr"></p>
        </div>

        <div class="um-field">
          <p class="um-label">Account Status</p>

          <div class="um-radio-group">
            <label class="um-radio-option">
              <input type="radio" name="status" value="active" checked />
              Active
            </label>

            <label class="um-radio-option">
              <input type="radio" name="status" value="inactive" />
              Inactive
            </label>
          </div>
          <p class="error" id="createStatusErr"></p>
        </div>
      </div>

      <div class="um-modal-footer">
        <button
          type="button"
          class="um-button um-button-light"
          id="user-cancel">
          Cancel
        </button>

        <button
          id="createUserButton"
          type="submit"
          class="um-button um-button-dark">
          Create User
        </button>
      </div>
    </form>
  </div>

  <!-- EDIT USER MODAL -->
  <div id="editUserModal" class="um-modal">
    <form
      id="editUserForm"
      class="um-modal-box"
      method="POST"
      action="admin_users.php"
      onsubmit="return validateEditUserForm();">

      <input
        type="hidden"
        name="action"
        value="edit" />

      <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>" />
      <div class="um-modal-top">
        <h3>Edit User</h3>

        <button type="button" class="um-close" id="edit-close">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <div class="um-modal-body">
        <input id="editUserId" name="userId" type="hidden" />

        <div class="um-field">
          <label for="editFullName">Full Name</label>
          <input id="editFullName" name="fullName" type="text" required />
          <p class="error" id="editFullNameErr"></p>
        </div>

        <div class="um-field">
          <label for="editPhone">Phone Number</label>
          <input id="editPhone" name="phone" type="tel" required />
          <p class="error" id="editPhoneErr"></p>
        </div>

        <div class="um-field">
          <label for="editUsername">Username (Immutable)</label>
          <input id="editUsername" type="text" disabled />
        </div>

        <div class="um-field">
          <label for="editRole">Role</label>
          <select id="editRole" disabled>

            <option value="student">Student</option>
            <option value="teacher">Teacher</option>
            <option value="accountant">Accountant</option>
            <option value="admin">Admin</option>

          </select>

          <p class="um-field-note">Role cannot be changed after creation.</p>
        </div>
      </div>

      <div class="um-modal-footer">
        <button
          type="button"
          class="um-button um-button-light"
          id="edit-cancel">
          Cancel
        </button>

        <button
          id="saveUserButton"
          type="submit"
          class="um-button um-button-dark">
          Save Changes
        </button>
      </div>
    </form>
  </div>

  <!-- DEACTIVATE USER MODAL -->
  <div id="deactivateUserModal" class="um-modal">
    <form
      id="deactivateUserForm"
      class="um-modal-box"
      method="POST"
      action="admin_users.php">

      <input
        type="hidden"
        name="action"
        value="deactivate" />

      <input
        type="hidden"
        name="userId"
        id="deactivateUserId" />

      <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>" />
      <div class="um-confirm-body">
        <div class="um-warning-icon">
          <i class="fa-solid fa-triangle-exclamation"></i>
        </div>

        <div>
          <h3 class="um-confirm-title">Deactivate this account?</h3>

          <p class="um-confirm-text">
            Are you sure you want to deactivate
            <span id="deactivateUserName">this user</span>'s account?
            Historical records will be kept, but the user will lose access to
            the portal immediately.
          </p>
        </div>
      </div>

      <div class="um-modal-footer">
        <button
          class="um-button um-button-light"
          id="deactivate-cancel"
          type="button">
          Cancel
        </button>

        <button
          type="submit"
          id="deactivateUserButton"
          class="um-button um-button-danger">
          Deactivate Account
        </button>
      </div>
    </form>
  </div>
  <!-- Activate User Modal -->
  <div id="activateUserModal" class="um-modal">
    <form
      id="activateUserForm"
      class="um-modal-box"
      method="POST"
      action="admin_users.php">

      <input
        type="hidden"
        name="action"
        value="activate" />

      <input
        type="hidden"
        name="userId"
        id="activateUserId" />

      <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>" />
      <div class="um-confirm-body">
        <div class="um-success-icon">
          <i class="fa-solid fa-circle-check"></i>
        </div>

        <div>
          <h3 class="um-confirm-title">Activate this account?</h3>

          <p class="um-confirm-text">
            Are you sure you want to activate
            <span id="activateUserName">this user</span>'s account? The user
            will regain access to the portal immediately and can continue
            using their account.
          </p>
        </div>
      </div>

      <div class="um-modal-footer">
        <button
          class="um-button um-button-light"
          id="activate-cancel"
          type="button">
          Cancel
        </button>

        <button type="submit" id="activateUserButton" class="um-button um-button-success">
          Activate Account
        </button>
      </div>
    </form>
  </div>
  <script src="JS/admin_users.js"></script>
</body>

</html>