<?php

require_once __DIR__ . "/Controller/CourseBatchController.php";

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin | Courses & Batches</title>
    <link rel="shortcut icon" href="../assets/logo.png" type="image/x-icon" />
    <link rel="stylesheet" href="CSS/admin.css" />
    <link rel="stylesheet" href="CSS/admin_courses-batches.css?v=3" />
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
          <div class="links active">
            <a href="admin_courses-batches.php"
              ><i class="fa-solid fa-book-open"></i>Courses & Batches</a
            >
          </div>
          <div class="links">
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
        <h4>Operations / <span>Courses & Batches</span></h4>
        <div class="user-box">
          <div class="user-logo">AU</div>
          <div class="logo-text">
            <h4><?= htmlspecialchars($_SESSION["full_name"]) ?></h4>
            <p>Administrator</p>
          </div>
        </div>
      </header>
      <!-- Main Page -->
      <div class="content">
        <div class="courses-page">
          <!-- Page heading -->
          <div class="courses-heading">
            <div class="courses-heading-text">
              <p class="courses-label">
                CURRICULUM &amp; OPERATIONS
              </p>
              <h2 class="courses-title">Courses & Batches</h2>
              <p class="courses-description">
                Manage academic offerings, active cohorts, teacher assignments,
                and fee schedules.
              </p>
            </div>
          </div>
          <p id="courseBatchMessage" role="status"></p>

          <!-- Courses -->
          <div class="courses-card">
            <div class="courses-card-top">
              <div class="courses-card-heading">
                <h3 class="courses-card-title">Courses</h3>
                <span class="count-badge" id="courseCount">Loading...</span>
              </div>
              <button type="button" class="add-button" id="open-course-modal" onclick="openCourse()" disabled>
                <i class="fa-solid fa-plus"></i>
                Add Course
              </button>
            </div>
            <div class="courses-table-box cb-hidden" id="coursesTableBox">
              <table class="courses-table">
                <thead>
                  <tr>
                    <th class="table-heading">Course Name</th>
                    <th class="table-heading">Short Description</th>
                    <th class="table-heading center-text">Status</th>
                    <th class="table-heading right-text">Actions</th>
                  </tr>
                </thead>

                <tbody id="coursesTableBody"></tbody>
              </table>
              <template id="courseRow">
                <tr>
                  <td class="table-cell">
                    <p class="course-name"></p>
                    <p class="course-code"></p>
                  </td>

                  <td class="table-cell course-description"></td>

                  <td class="table-cell center-text">
                    <span class="active-badge">
                      <span class="status-dot"></span>
                      <span class="status-label"></span>
                    </span>
                  </td>

                  <td class="table-cell right-text">
                    <button
                      type="button"
                      class="edit-course-button edit-button"
                    >
                      Edit
                    </button>
                    <button type="button" class="delete-course-button delete-button">Delete</button>
                  </td>
                </tr>
              </template>
            </div>

            <div class="cb-hidden" id="coursesEmpty">
              <div class="cb-empty" id="coursesEmptyState">
                <div class="cb-empty-icon">
                  <i class="fa-regular fa-folder-open"></i>
                </div>
                <h4 class="cb-empty-title">No courses added yet.</h4>
                <p class="cb-empty-text">
                  Create your first curriculum course to start scheduling
                  batches.
                </p>
                <button type="button" class="add-button" id="empty-add-course" onclick="openCourse()">
                  <i class="fa-solid fa-plus"></i>
                  Add Course
                </button>
              </div>
            </div>
          </div>

          <!-- Batches -->
          <div class="courses-card">
            <div class="courses-card-top">
              <div class="courses-card-heading">
                <h3 class="courses-card-title">Batches</h3>
                <span class="count-badge" id="batchCount">Loading...</span>
              </div>

              <button type="button" class="add-button" id="open-batch-modal" onclick="openBatch()" disabled>
                <i class="fa-solid fa-plus"></i>
                Add Batch
              </button>
            </div>

            <div class="courses-table-box cb-hidden" id="batchesTableBox">
              <table class="batches-table">
                <thead>
                  <tr>
                    <th class="table-heading">Batch Name</th>
                    <th class="table-heading">Course</th>
                    <th class="table-heading">Assigned Teacher</th>
                    <th class="table-heading">Schedule</th>
                    <th class="table-heading center-text">Capacity</th>
                    <th class="table-heading right-text">Monthly Fee</th>
                    <th class="table-heading center-text">Status</th>
                    <th class="table-heading right-text">Actions</th>
                  </tr>
                </thead>

                <tbody id="batchesTableBody"></tbody>
              </table>
              <template id="batchRow">
                <tr>
                  <td class="table-cell batch-title"></td>

                  <td class="table-cell">
                    <span class="subject-badge"></span>
                  </td>

                  <td class="table-cell">
                    <div class="teacher-info">
                      <span class="teacher-avatar"></span>
                      <span class="teacher-name"></span>
                    </div>
                  </td>

                  <td class="table-cell batch-schedule"></td>
                  <td class="table-cell center-text batch-capacity"></td>

                  <td class="table-cell monthly-fee right-text"></td>

                  <td class="table-cell center-text">
                    <span class="active-badge">
                      <span class="status-dot"></span>
                      <span class="status-label"></span>
                    </span>
                  </td>

                  <td class="table-cell right-text">
                    <button
                      type="button"
                      class="edit-button edit-batch-button"
                    >
                      Edit
                    </button>
                    <button type="button" class="delete-batch-button delete-button">Delete</button>
                  </td>
                </tr>
              </template>
            </div>

            <div class="cb-hidden" id="batchesEmpty">
              <div class="cb-empty" id="batchesEmptyState">
                <div class="cb-empty-icon">
                  <i class="fa-regular fa-calendar"></i>
                </div>
                <h4 class="cb-empty-title">No batches added yet.</h4>
                <p class="cb-empty-text">
                  Assign a teacher and set up class schedules for your enrolled
                  courses.
                </p>
                <button type="button" class="add-button" id="empty-add-batch" onclick="openBatch()">
                  <i class="fa-solid fa-plus"></i>
                  Add Batch
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Add and edit a course with the same form. -->
    <div id="courseModal" class="cb-modal">
      <form
        id="courseForm"
        class="cb-modal-box"
        method="POST"
        action="admin_courses-batches.php?format=json"
      >
        <input type="hidden" id="courseAction" name="action" value="createCourse" />
        <input type="hidden" id="courseId" name="courseId" />
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>" />
        <div class="cb-modal-top">
          <h3 id="courseTitle">Add New Course</h3>
          <button type="button" class="cb-close" id="course-close" onclick="closeCourse()">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <div class="cb-modal-body">
          <div class="cb-field" id="courseNameField">
            <label for="courseName"
              >Course Name <span class="cb-req">*</span></label
            >
            <div class="cb-input-wrap">
              <input
                id="courseName"
                name="courseName"
                required
                maxlength="120"
                type="text"
                placeholder="Enter course name"
              />
            </div>
          </div>

          <div class="cb-field" id="courseDescField">
            <label for="courseDesc">Short Description <span class="cb-req">*</span></label>
            <textarea
              id="courseDesc"
              name="courseDesc"
              required
              rows="4"
              placeholder="Write a short description"
            ></textarea>
          </div>

          <div class="cb-field">
            <p class="cb-label">Status</p>
            <div class="cb-radio-group">
              <label class="cb-radio-option">
                <input
                  type="radio"
                  name="courseStatus"
                  value="active"
                  checked
                />
                Active
              </label>
              <label class="cb-radio-option">
                <input type="radio" name="courseStatus" value="inactive" />
                Inactive
              </label>
            </div>
          </div>
        </div>

        <p id="courseError" class="cb-error form-error" role="alert"></p>
        <div class="cb-modal-footer">
          <button type="button" class="cb-btn cb-btn-light" id="course-cancel" onclick="closeCourse()">
            Cancel
          </button>
          <button
            type="submit"
            class="cb-btn cb-btn-dark"
            id="saveCourseButton"
          >
            Save Course
          </button>
        </div>
      </form>
    </div>

    <!-- Add and edit a batch with the same form. -->
    <div id="batchModal" class="cb-modal">
      <form
        id="batchForm"
        class="cb-modal-box"
        method="POST"
        action="admin_courses-batches.php?format=json"
      >
        <input type="hidden" id="batchAction" name="action" value="createBatch" />
        <input type="hidden" id="batchId" name="batchId" />
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>" />
        <div class="cb-modal-top">
          <h3 id="batchTitle">Add New Batch</h3>
          <button type="button" class="cb-close" id="batch-close" onclick="closeBatch()">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <div class="cb-modal-body">
          <div class="cb-field-row">
            <div class="cb-field" id="batchNameField">
              <label for="batchName">Batch Name <span class="cb-req">*</span></label>
              <input id="batchName" name="batchName" required maxlength="120"
                type="text" placeholder="Enter batch identifier..." />
            </div>
            <div class="cb-field">
              <label for="batchStatus">Status</label>
              <select id="batchStatus" name="batchStatus">
                <option value="active" selected>Active</option>
                <option value="upcoming">Upcoming</option>
                <option value="inactive">Inactive</option>
              </select>
            </div>
          </div>

          <div class="cb-field-row">
            <div class="cb-field" id="batchCourseField">
              <label for="batchCourse">Course <span class="cb-req">*</span></label>
              <select id="batchCourse" name="batchCourse" required>
                <option value="" selected disabled>Select course</option>
              </select>
            </div>

            <div class="cb-field" id="batchTeacherField">
              <label for="batchTeacher">Assigned Teacher <span class="cb-req">*</span></label>
              <select id="batchTeacher" name="batchTeacher" required>
                <option value="" selected disabled>Select teacher</option>
              </select>
            </div>
          </div>

          <div class="cb-field">
            <div class="day-heading">
              <span class="cb-label">Weekly schedule <span class="cb-req">*</span></span>
              <button type="button" id="addDay">+ Add day</button>
            </div>
            <div id="batchDays"></div>
            <template id="dayRow">
              <div class="day-row">
                <select name="batchDays[]" aria-label="Day of week" required>
                  <option value="" disabled selected>Select day</option>
                  <option>Sunday</option>
                  <option>Monday</option>
                  <option>Tuesday</option>
                  <option>Wednesday</option>
                  <option>Thursday</option>
                  <option>Friday</option>
                  <option>Saturday</option>
                </select>
                <button type="button" class="remove-day">Remove</button>
              </div>
            </template>
            <p id="previousSchedule" class="cb-hint"></p>
          </div>
          <div class="cb-field-row">
            <div class="cb-field">
              <label for="startTime">Start Time <span class="cb-req">*</span></label>
              <input type="time" id="startTime" name="startTime" required />
            </div>
            <div class="cb-field">
              <label for="endTime">End Time <span class="cb-req">*</span></label>
              <input type="time" id="endTime" name="endTime" required />
            </div>
          </div>

          <div class="cb-field-row">
            <div class="cb-field" id="batchFeeField">
              <label for="batchFee"
                >Monthly Fee <span class="cb-req">*</span></label
              >
              <div class="cb-input-wrap">
                <input
                  id="batchFee"
                  name="batchFee"
                  required
                  type="number"
                  min="0.01"
                  max="9999999999.99"
                  step="0.01"
                  placeholder="0"
                />
              </div>
            </div>

            <div class="cb-field">
              <label for="batchCapacity">Capacity (seats)</label>
              <input type="number" name="batchCapacity" id="batchCapacity" min="1"
                max="2147483647" step="1" placeholder="No limit" />
            </div>
          </div>

          <div class="cb-note">
            <i class="fa-solid fa-circle-info"></i>
            Changing the fee does not affect existing enrollments.
          </div>
        </div>

        <p id="batchError" class="cb-error form-error" role="alert"></p>
        <div class="cb-modal-footer">
          <button type="button" class="cb-btn cb-btn-light" id="batch-cancel" onclick="closeBatch()">
            Cancel
          </button>
          <button type="submit" class="cb-btn cb-btn-dark" id="saveBatchButton">
            Save Batch
          </button>
        </div>
      </form>
    </div>
    <div id="deleteModal" class="cb-modal">
      <form id="deleteForm" class="cb-modal-box" method="POST" action="admin_courses-batches.php?format=json">
        <input type="hidden" name="action" id="deleteAction" />
        <input type="hidden" name="recordId" id="deleteId" />
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>" />
        <div class="cb-modal-top"><h3 id="deleteTitle">Confirm deletion</h3></div>
        <div class="cb-modal-body">
          <p>Permanently delete <strong id="deleteName"></strong>? This cannot be undone.</p>
        </div>
        <p class="cb-error form-error" role="alert"></p>
        <div class="cb-modal-footer">
          <button type="button" class="cb-btn cb-btn-light" id="deleteCancel">Cancel</button>
          <button type="submit" class="cb-btn cb-btn-danger" id="confirmDelete">Delete</button>
        </div>
      </form>
    </div>
    <script src="JS/admin_courses-batches.js?v=3"></script>
  </body>
</html>
