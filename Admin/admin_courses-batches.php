<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin | Courses & Batches</title>
    <link rel="shortcut icon" href="../assets/logo.png" type="image/x-icon" />
    <link rel="stylesheet" href="CSS/admin.css" />
    <link rel="stylesheet" href="CSS/admin_courses-batches.css" />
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
      <div class="sidebar-bottom">
        <button>
          <i class="fa-solid fa-arrow-right-from-bracket"></i>Sign Out
        </button>
      </div>
    </nav>
    <div class="main-content">
      <header>
        <h4>Operations / <span>Courses & Batches</span></h4>
        <div class="user-box">
          <div class="user-logo">AU</div>
          <div class="logo-text">
            <h4>Admin User</h4>
            <p>Main Campus</p>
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
                CURRICULUM & OPERATIONS ·
                <span class="academic-year">ACADEMIC YEAR 2025</span>
              </p>
              <h2 class="courses-title">Courses & Batches</h2>
              <p class="courses-description">
                Manage academic offerings, active cohorts, teacher assignments,
                and fee schedules.
              </p>
            </div>
            <div class="campus-badge">
              <span class="green-dot"></span>
              Main Campus
            </div>
          </div>
          <!-- Courses -->
          <div class="courses-card">
            <div class="courses-card-top">
              <div class="courses-card-heading">
                <h3 class="courses-card-title">Courses</h3>
                <span class="count-badge">4 Active Courses</span>
              </div>
              <button type="button" class="add-button" id="open-course-modal">
                <i class="fa-solid fa-plus"></i>
                Add Course
              </button>
            </div>
            <div class="courses-table-box" id="coursesTableBox">
              <table class="courses-table">
                <thead>
                  <tr>
                    <th class="table-heading">Course Name</th>
                    <th class="table-heading">Short Description</th>
                    <th class="table-heading center-text">Status</th>
                    <th class="table-heading right-text">Actions</th>
                  </tr>
                </thead>

                <tbody>
                  <tr>
                    <td class="table-cell">
                      <p class="course-name">HSC Physics</p>
                      <p class="course-code">PHY-HSC-101</p>
                    </td>

                    <td class="table-cell course-description">
                      Comprehensive fundamental and exam preparation covering
                      Newtonian mechanics, thermodynamics, and optics.
                    </td>

                    <td class="table-cell center-text">
                      <span class="active-badge">
                        <span class="status-dot"></span>
                        Active
                      </span>
                    </td>

                    <td class="table-cell right-text">
                      <button
                        type="button"
                        class="edit-course-button edit-button"
                      >
                        Edit
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Empty state: courses. Hidden by default. Remove cb-hidden when there are no courses. -->
            <div class="cb-hidden">
              <div class="cb-empty" id="coursesEmptyState">
                <div class="cb-empty-icon">
                  <i class="fa-regular fa-folder-open"></i>
                </div>
                <h4 class="cb-empty-title">No courses added yet.</h4>
                <p class="cb-empty-text">
                  Create your first curriculum course to start scheduling
                  batches.
                </p>
                <button type="button" class="add-button" id="empty-add-course">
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
                <span class="count-badge">4 Active Batches</span>
              </div>

              <button type="button" class="add-button" id="open-batch-modal">
                <i class="fa-solid fa-plus"></i>
                Add Batch
              </button>
            </div>

            <div class="courses-table-box" id="batchesTableBox">
              <table class="batches-table">
                <thead>
                  <tr>
                    <th class="table-heading">Batch Name</th>
                    <th class="table-heading">Course</th>
                    <th class="table-heading">Assigned Teacher</th>
                    <th class="table-heading">Schedule</th>
                    <th class="table-heading right-text">Monthly Fee</th>
                    <th class="table-heading center-text">Status</th>
                    <th class="table-heading right-text">Actions</th>
                  </tr>
                </thead>

                <tbody>
                  <tr>
                    <td class="table-cell batch-title">Physics Morning A</td>

                    <td class="table-cell">
                      <span class="subject-badge">HSC Physics</span>
                    </td>

                    <td class="table-cell">
                      <div class="teacher-info">
                        <span class="teacher-avatar">KH</span>
                        <span>Mr. Kamal Hossain</span>
                      </div>
                    </td>

                    <td class="table-cell batch-schedule">
                      Sun, Tue, Thu: 5–6 PM
                    </td>

                    <td class="table-cell monthly-fee right-text">৳1,500</td>

                    <td class="table-cell center-text">
                      <span class="active-badge">
                        <span class="status-dot"></span>
                        Active
                      </span>
                    </td>

                    <td class="table-cell right-text">
                      <button
                        type="button"
                        class="edit-button edit-batch-button"
                      >
                        Edit
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Empty state: batches. Hidden by default. Remove cb-hidden when there are no batches. -->
            <div class="cb-hidden">
              <div class="cb-empty" id="batchesEmptyState">
                <div class="cb-empty-icon">
                  <i class="fa-regular fa-calendar"></i>
                </div>
                <h4 class="cb-empty-title">No batches added yet.</h4>
                <p class="cb-empty-text">
                  Assign a teacher and set up class schedules for your enrolled
                  courses.
                </p>
                <button type="button" class="add-button" id="empty-add-batch">
                  <i class="fa-solid fa-plus"></i>
                  Add Batch
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ADD COURSE MODAL -->
    <div id="courseModal" class="cb-modal">
      <form
        id="courseForm"
        class="cb-modal-box"
        onsubmit="return validateAddCourse();"
      >
        <div class="cb-modal-top">
          <h3>Add New Course</h3>
          <button type="button" class="cb-close" id="course-close">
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
                type="text"
                placeholder="Enter course name"
              />
            </div>
            <p class="cb-error" id="courseNameErr"></p>
          </div>

          <div class="cb-field" id="courseDescField">
            <label for="courseDesc">Short Description</label>
            <textarea
              id="courseDesc"
              name="courseDesc"
              rows="4"
              placeholder="Write a short description"
            ></textarea>
            <p class="cb-error" id="courseDescErr"></p>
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
            <p class="cb-error" id="statusErr"></p>
          </div>
        </div>

        <div class="cb-modal-footer">
          <button type="button" class="cb-btn cb-btn-light" id="course-cancel">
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

    <!-- ADD BATCH MODAL -->
    <div id="batchModal" class="cb-modal">
      <form
        id="batchForm"
        class="cb-modal-box"
        onsubmit="return validateAddBatch();"
      >
        <div class="cb-modal-top">
          <h3>Add New Batch</h3>
          <button type="button" class="cb-close" id="batch-close">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <div class="cb-modal-body">
          <div class="cb-field" id="batchNameField">
            <label for="batchName"
              >Batch Name <span class="cb-req">*</span></label
            >
            <div class="cb-input-wrap">
              <input
                id="batchName"
                name="batchName"
                type="text"
                placeholder="Enter batch identifier..."
              />
            </div>
            <p class="cb-error" id="batchNameErr"></p>
          </div>

          <div class="cb-field-row">
            <div class="cb-field" id="batchCourseField">
              <label for="batchCourse">Course</label>
              <select id="batchCourse" name="batchCourse">
                <option value="" selected disabled>Select course</option>
              </select>
              <p class="cb-error" id="batchCourseErr"></p>
            </div>

            <div class="cb-field" id="batchTeacherField">
              <label for="batchTeacher">Assigned Teacher</label>
              <select id="batchTeacher" name="batchTeacher">
                <option value="" selected disabled>Select teacher</option>
              </select>
              <p class="cb-error" id="batchTeacherErr"></p>
            </div>
          </div>

          <div class="cb-field" id="batchScheduleField">
            <label for="batchSchedule">Weekly Schedule</label>
            <input
              id="batchSchedule"
              name="batchSchedule"
              type="text"
              placeholder="Friday, Saturday: 3:00 - 5:00 PM"
            />
            <p class="cb-hint">Example: Sunday, Tuesday, Thursday: 5-6 PM</p>
            <p class="cb-error" id="batchScheduleErr"></p>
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
                  type="number"
                  min="0"
                  placeholder="0"
                />
              </div>
              <p class="cb-error" id="batchFeeErr"></p>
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

          <div class="cb-note">
            <i class="fa-solid fa-circle-info"></i>
            Changing the fee does not affect existing enrollments.
          </div>
        </div>

        <div class="cb-modal-footer">
          <button type="button" class="cb-btn cb-btn-light" id="batch-cancel">
            Cancel
          </button>
          <button type="submit" class="cb-btn cb-btn-dark" id="saveBatchButton">
            Save Batch
          </button>
        </div>
      </form>
    </div>
    <!-- Edit Course Modal -->
    <div id="editCourseModal" class="cb-modal">
      <form
        id="editCourseForm"
        class="cb-modal-box"
        onsubmit="return validateEditCourse();"
      >
        <div class="cb-modal-top">
          <h3>Edit Course</h3>
          <button type="button" class="cb-close" id="edit-course-close">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <div class="cb-modal-body">
          <input id="editCourseId" name="courseId" type="hidden" />

          <div class="cb-field" id="editCourseNameField">
            <label for="editCourseName"
              >Course Name <span class="cb-req">*</span></label
            >
            <div class="cb-input-wrap">
              <input
                id="editCourseName"
                name="courseName"
                type="text"
                placeholder="Enter course name"
              />
            </div>
            <p class="cb-error" id="editCourseNameErr"></p>
          </div>

          <div class="cb-field" id="editCourseDescField">
            <label for="editCourseDesc">Short Description</label>
            <textarea
              id="editCourseDesc"
              name="courseDesc"
              rows="4"
              placeholder="Write a short description"
            ></textarea>
            <p class="cb-error" id="editCourseDescErr"></p>
          </div>

          <div class="cb-field">
            <p class="cb-label">Status</p>
            <div class="cb-radio-group">
              <label class="cb-radio-option">
                <input
                  type="radio"
                  name="editCourseStatus"
                  value="active"
                  checked
                />
                Active
              </label>
              <label class="cb-radio-option">
                <input type="radio" name="editCourseStatus" value="inactive" />
                Inactive
              </label>
            </div>
          </div>
        </div>

        <div class="cb-modal-footer">
          <button
            type="button"
            class="cb-btn cb-btn-light"
            id="edit-course-cancel"
          >
            Cancel
          </button>
          <button
            type="submit"
            class="cb-btn cb-btn-dark"
            id="updateCourseButton"
          >
            Save Changes
          </button>
        </div>
      </form>
    </div>

    <!-- EDIT BATCH MODAL -->
    <div id="editBatchModal" class="cb-modal">
      <form
        id="editBatchForm"
        class="cb-modal-box"
        onsubmit="return validateEditBatch();"
      >
        <div class="cb-modal-top">
          <h3>Edit Batch</h3>
          <button type="button" class="cb-close" id="edit-batch-close">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <div class="cb-modal-body">
          <input id="editBatchId" name="batchId" type="hidden" />

          <div class="cb-field" id="editBatchNameField">
            <label for="editBatchName"
              >Batch Name <span class="cb-req">*</span></label
            >
            <div class="cb-input-wrap">
              <input
                id="editBatchName"
                name="batchName"
                type="text"
                placeholder="Enter batch identifier..."
              />
            </div>
            <p class="cb-error" id="editBatchNameErr"></p>
          </div>

          <div class="cb-field-row">
            <div class="cb-field" id="editBatchCourseField">
              <label for="editBatchCourse">Course</label>
              <select id="editBatchCourse" name="batchCourse">
                <option value="" selected disabled>Select course</option>
              </select>
              <p class="cb-error" id="editBatchCourseErr"></p>
            </div>

            <div class="cb-field" id="editBatchTeacherField">
              <label for="editBatchTeacher">Assigned Teacher</label>
              <select id="editBatchTeacher" name="batchTeacher">
                <option value="" selected disabled>Select teacher</option>
              </select>
              <p class="cb-error" id="editBatchTeacherErr"></p>
            </div>
          </div>

          <div class="cb-field" id="editBatchScheduleField">
            <label for="editBatchSchedule">Weekly Schedule</label>
            <input
              id="editBatchSchedule"
              name="batchSchedule"
              type="text"
              placeholder="Friday, Saturday: 3:00 - 5:00 PM"
            />
            <p class="cb-hint">Example: Sunday, Tuesday, Thursday: 5-6 PM</p>
            <p class="cb-error" id="editBatchScheduleErr"></p>
          </div>

          <div class="cb-field-row">
            <div class="cb-field" id="editBatchFeeField">
              <label for="editBatchFee"
                >Monthly Fee <span class="cb-req">*</span></label
              >
              <div class="cb-input-wrap">
                <input
                  id="editBatchFee"
                  name="batchFee"
                  type="number"
                  min="0"
                  placeholder="0"
                />
              </div>
              <p class="cb-error" id="editBatchFeeErr"></p>
            </div>

            <div class="cb-field">
              <label for="editBatchStatus">Status</label>
              <select id="editBatchStatus" name="batchStatus">
                <option value="active" selected>Active</option>
                <option value="upcoming">Upcoming</option>
                <option value="inactive">Inactive</option>
              </select>
            </div>
          </div>

          <div class="cb-note">
            <i class="fa-solid fa-circle-info"></i>
            Changing the fee does not affect existing enrollments.
          </div>
        </div>

        <div class="cb-modal-footer">
          <button
            type="button"
            class="cb-btn cb-btn-light"
            id="edit-batch-cancel"
          >
            Cancel
          </button>
          <button
            type="submit"
            class="cb-btn cb-btn-dark"
            id="updateBatchButton"
          >
            Save Changes
          </button>
        </div>
      </form>
    </div>
    <script src="JS/admin_courses-batches.js"></script>
  </body>
</html>
