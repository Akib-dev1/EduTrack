<?php

require_once __DIR__ . "/Controller/EnrollmentController.php";

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin | Student Enrollment</title>
    <link rel="stylesheet" href="CSS/admin.css" />
    <link rel="stylesheet" href="CSS/admin_enrollment.css?v=3" />
    <script
      src="https://kit.fontawesome.com/2f2e6479ad.js"
      crossorigin="anonymous"
    ></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap"
      rel="stylesheet"
    />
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
            <a href="admin_dashboard.php"
              ><i class="fa-solid fa-table-cells-large"></i> Dashboard</a
            >
          </div>
          <div class="links">
            <a href="admin_users.php"
              ><i class="fa-solid fa-users"></i>User Management</a
            >
          </div>
          <div class="links">
            <a href="admin_courses-batches.php"
              ><i class="fa-solid fa-book-open"></i>Courses & Batches</a
            >
          </div>
          <div class="links active">
            <a href="admin_studentEnroll.php"
              ><i class="fa-solid fa-user-check"></i>Student Enrollment</a
            >
          </div>
        </div>
      </div>
      <form class="sidebar-bottom" action="../Controller/LogoutController.php" method="POST">
        <button type="submit">
          <i class="fa-solid fa-arrow-right-from-bracket"></i>Sign Out
        </button>
      </form>
    </nav>
    <div class="main-content">
      <header>
        <h4>Operations / <span>Student Enrollment</span></h4>
        <div class="user-box">
          <div class="user-logo">AU</div>
          <div class="logo-text">
            <h4><?= htmlspecialchars($_SESSION["full_name"]) ?></h4>
            <p>Administrator</p>
          </div>
        </div>
      </header>
      <!-- Main Page -->
      <div class="content enrollment-page">
        <!-- Page Heading -->
        <div class="en-page-top">
          <div>
            <h1 class="en-heading">Student Enrollment</h1>
            <p class="en-description">
              Manage student enrollments, batch assignments, monthly fees, and
              enrollment periods.
            </p>
          </div>

          <button type="button" class="en-primary-button" id="openEnroll" disabled>
            <i class="fa-solid fa-plus" aria-hidden="true"></i>
            Enroll Students
          </button>
        </div>

        <p id="enrollmentMessage" role="status"></p>

        <!-- Summary Cards -->
        <div class="en-cards">
          <div class="en-card">
            <div class="en-card-text">
              <h2 class="en-card-title">Active Batches</h2>
              <p class="en-card-number" id="activeBatches">—</p>
              <p class="en-card-note">Batches with active enrollments</p>
            </div>

            <div class="en-card-icon">
              <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
            </div>
          </div>

          <div class="en-card">
            <div class="en-card-text">
              <h2 class="en-card-title">Active Enrollments</h2>
              <p class="en-card-number" id="activeEnrollments">—</p>
              <p class="en-card-note" id="studentCount">Currently enrolled students</p>
            </div>

            <div class="en-card-icon">
              <i class="fa-solid fa-user-check" aria-hidden="true"></i>
            </div>
          </div>

          <div class="en-card">
            <div class="en-card-text">
              <h2 class="en-card-title">Monthly Fees</h2>
              <p class="en-card-number" id="monthlyFees">—</p>
              <p class="en-card-note">Total fees from active enrollments</p>
            </div>

            <div class="en-card-icon">
              <i class="fa-solid fa-money-bill-wave" aria-hidden="true"></i>
            </div>
          </div>

          <div class="en-card">
            <div class="en-card-text">
              <h2 class="en-card-title">Ended Enrollments</h2>
              <p class="en-card-number" id="endedEnrollments">—</p>
              <p class="en-card-note">Previous enrollment records</p>
            </div>

            <div class="en-card-icon">
              <i class="fa-solid fa-box-archive" aria-hidden="true"></i>
            </div>
          </div>
        </div>

        <!-- Search and Filters -->
        <div class="en-toolbar">
          <div class="en-search">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <input
              type="search"
              id="enrollment-search"
              placeholder="Search by student name or ID..."
              aria-label="Search enrollments by student name or ID"
            />
          </div>

          <select
            id="enrollment-batch"
            class="en-select en-batch-select"
            aria-label="Filter enrollments by batch"
          >
            <option value="">All Batches</option>
          </select>

          <select
            id="enrollment-status"
            class="en-select en-status-select"
            aria-label="Filter enrollments by status"
          >
            <option value="">All Statuses</option>
            <option value="active">Active</option>
            <option value="ended">Ended</option>
            <option value="upcoming">Upcoming</option>
          </select>

          <p class="en-filter-note">
            <span class="en-blue-dot" aria-hidden="true"></span>
            <span id="filterCount"></span>
          </p>
        </div>

        <!-- Enrollment Records -->
        <div class="en-table-card">
          <div class="en-table-scroll">
            <table class="en-table" aria-label="Student enrollment records">
              <thead>
                <tr>
                  <th scope="col">Student</th>
                  <th scope="col">Batch</th>
                  <th scope="col">Course</th>
                  <th scope="col">Start Month</th>
                  <th scope="col">End Month</th>
                  <th scope="col" class="en-fee-column">Monthly Fee</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="en-actions-column">Actions</th>
                </tr>
              </thead>

              <tbody id="enrollmentRows"></tbody>
            </table>

            <template id="enrollmentRow">
              <tr>
                <td>
                  <div class="en-student">
                    <div class="en-avatar" aria-hidden="true"></div>
                    <div>
                      <p class="en-student-name"></p>
                      <p class="en-student-id"></p>
                    </div>
                  </div>
                </td>
                <td><div class="en-batch-name"></div></td>
                <td><span class="en-course"></span></td>
                <td class="start-month"></td>
                <td class="end-month"></td>
                <td class="en-fee-column"></td>
                <td>
                  <span class="en-status">
                    <span class="en-status-dot"></span>
                    <span class="status-label"></span>
                  </span>
                </td>
                <td>
                  <div class="en-actions">
                    <button type="button" class="en-edit-button">Edit Dates</button>
                    <button type="button" class="en-transfer-button">Change Batch</button>
                    <button type="button" class="en-end-button">End Enrollment</button>
                    <button type="button" class="en-cancel-button">Cancel Enrollment</button>
                  </div>
                </td>
              </tr>
            </template>
          </div>

          <div class="en-table-footer" id="recordCount">Loading enrollments...</div>
        </div>
      </div>
    </div>
    <!-- ENROLL STUDENT MODAL -->
    <div id="enrollModal" class="en-modal">
      <form id="enrollForm" class="en-modal-box" method="POST" action="admin_studentEnroll.php?format=json">
        <input type="hidden" name="action" id="enrollAction" value="enroll" />
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>" />
        <div class="en-modal-top">
          <h3><i class="fa-solid fa-user-plus"></i> Enroll Students</h3>
          <button type="button" class="en-close" id="enroll-close">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <div class="en-modal-body">
          <div class="en-placement">
            <div class="en-field">
              <label for="enrollBatch">Batch</label>
              <select id="enrollBatch" name="enrollBatch" required>
                <option value="" selected disabled>Select batch</option>
              </select>
            </div>

            <div class="en-field-row">
              <div class="en-field">
                <label for="enrollStart">Start Month</label>
                <input id="enrollStart" name="enrollStart" required type="month" min="1000-01" max="9999-12" />
              </div>

              <div class="en-field">
                <label for="enrollEnd"
                  >End Month <span class="en-optional">(optional)</span></label
                >
                <input id="enrollEnd" name="enrollEnd" type="month" min="1000-01" max="9999-12" />
                <p class="en-hint">
                  The end month is included. Leave blank for ongoing enrollment.
                </p>
              </div>
            </div>

            <div class="en-fee-box">
              <i class="fa-solid fa-lock"></i>
              <div class="en-fee-text">
                <p class="en-fee-label">Monthly fee per student</p>
                <p class="en-hint">
                  All selected students get this fee.
                </p>
              </div>
              <p class="en-fee-amount" id="enrollFee">—</p>
            </div>
          </div>

          <div class="en-field">
            <span class="en-picker-label">Students</span>
            <details id="studentPicker" open>
              <summary id="studentCountLabel">Select students</summary>
              <input type="search" id="studentSearch" placeholder="Search name or username"
                aria-label="Find students" />
              <div class="en-picker-actions">
                <button type="button" id="selectVisible">Select visible</button>
                <button type="button" id="clearStudents">Clear selection</button>
              </div>
              <div id="studentList"></div>
              <p class="en-hint" id="studentListMessage"></p>
            </details>
            <template id="studentOption">
              <label class="en-student-option">
                <input type="checkbox" name="enrollStudent[]" />
                <span></span>
              </label>
            </template>
          </div>
        </div>

        <p class="en-alert-error form-error" role="alert"></p>
        <div class="en-modal-footer">
          <button type="button" class="en-btn en-btn-light" id="enroll-cancel">
            Cancel
          </button>
          <button
            type="submit"
            class="en-btn en-btn-dark"
            id="saveEnrollButton"
          >
            Enroll
          </button>
        </div>
      </form>
    </div>

    <!-- EDIT ENROLLMENT MODAL -->
    <div id="editEnrollModal" class="en-modal">
      <form id="editEnrollForm" class="en-modal-box" method="POST" action="admin_studentEnroll.php?format=json">
        <input type="hidden" name="action" id="editEnrollAction" value="edit" />
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>" />
        <input type="hidden" name="enrollmentId" id="editEnrollId" />
        <div class="en-modal-top">
          <h3>
            <i class="fa-regular fa-calendar-check"></i> <span id="editTitle">Edit Enrollment</span>
          </h3>
          <button type="button" class="en-close" id="edit-enroll-close">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <div class="en-modal-body">
          <div class="en-field">
            <label for="editEnrollStudent">Student</label>
            <div class="en-lock-wrap">
              <input
                id="editEnrollStudent"
                type="text"
                readonly
              />
              <i class="fa-solid fa-lock"></i>
            </div>
          </div>

          <div class="en-field">
            <label for="editEnrollBatch">Batch Assignment</label>
            <div class="en-lock-wrap">
              <input
                id="editEnrollBatch"
                type="text"
                readonly
              />
              <i class="fa-solid fa-lock"></i>
            </div>
          </div>

          <div class="en-field">
            <label>Agreed Fee</label>
            <div class="en-fee-readonly">
              <p class="en-fee-amount" id="editEnrollFee">—</p>
              <p class="en-hint">Fee cannot be changed here.</p>
            </div>
          </div>

          <div class="en-field-row">
            <div class="en-field">
              <label for="editEnrollStart">Start Month</label>
              <input
                id="editEnrollStart"
                name="enrollStart" required
                type="month" min="1000-01" max="9999-12"
              />
            </div>

            <div class="en-field">
              <label for="editEnrollEnd">End Month (optional)</label>
              <input
                id="editEnrollEnd"
                name="enrollEnd"
                type="month" min="1000-01" max="9999-12"
              />
              <p class="en-hint">The end month is included. Clear it to continue indefinitely.</p>
            </div>
          </div>
        </div>

        <p class="en-alert-error form-error" role="alert"></p>
        <div class="en-modal-footer">
          <button
            type="button"
            class="en-btn en-btn-light"
            id="edit-enroll-cancel"
          >
            Cancel
          </button>
          <button
            type="submit"
            class="en-btn en-btn-dark"
            id="updateEnrollButton"
          >
            Save Changes
          </button>
        </div>
      </form>
    </div>

    <!-- Move a student from the chosen month onward. -->
    <div id="transferModal" class="en-modal">
      <form id="transferForm" class="en-modal-box" method="POST" action="admin_studentEnroll.php?format=json">
        <input type="hidden" name="action" value="transfer" />
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>" />
        <input type="hidden" name="enrollmentId" id="transferId" />
        <input type="hidden" name="originalBatch" id="transferOriginal" />
        <div class="en-modal-top"><h3>Change Batch</h3></div>
        <div class="en-modal-body">
          <p id="transferStudent"></p>
          <div class="en-field">
            <label for="transferBatch">New Batch</label>
            <select id="transferBatch" name="enrollBatch" required>
              <option value="" disabled selected>Select batch</option>
            </select>
          </div>
          <div class="en-field">
            <label for="transferMonth">First month in the new batch</label>
            <input type="month" id="transferMonth" name="transferMonth" required />
            <p class="en-hint" id="transferNote"></p>
          </div>
          <div class="en-fee-box">
            <div class="en-fee-text"><p class="en-fee-label">New monthly fee</p></div>
            <p class="en-fee-amount" id="transferFee">—</p>
          </div>
        </div>
        <p class="en-alert-error form-error" role="alert"></p>
        <div class="en-modal-footer">
          <button type="button" class="en-btn en-btn-light">Cancel</button>
          <button type="submit" class="en-btn en-btn-dark">Change Batch</button>
        </div>
      </form>
    </div>

    <!-- Confirm ending, reopening or canceling an enrollment. -->
    <div id="endEnrollModal" class="en-modal">
      <form id="endEnrollForm" class="en-modal-box" method="POST" action="admin_studentEnroll.php?format=json">
        <input type="hidden" name="action" id="endEnrollAction" value="end" />
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>" />
        <input type="hidden" name="enrollmentId" id="endEnrollId" />
        <input type="hidden" name="originalBatch" id="cancelOriginal" />
        <div class="en-modal-body en-end-top">
          <div class="en-end-icon">
            <i class="fa-solid fa-triangle-exclamation"></i>
          </div>
          <div>
            <h3 class="en-end-title" id="confirmTitle">End this enrollment?</h3>
            <p class="en-end-sub" id="endEnrollSub"></p>
          </div>
        </div>

        <div class="en-modal-body">
          <div class="en-end-message" id="confirmMessage"></div>
        </div>

        <p class="en-alert-error form-error" role="alert"></p>
        <div class="en-modal-footer">
          <button
            type="button"
            class="en-btn en-btn-light"
            id="end-enroll-cancel"
          >
            Go Back
          </button>
          <button
            type="submit"
            class="en-btn en-btn-danger"
            id="confirmEndButton"
          >
            <i class="fa-regular fa-circle-xmark"></i> End Enrollment
          </button>
        </div>
      </form>
    </div>

    <script src="JS/admin_studentEnroll.js?v=3"></script>
  </body>
</html>
