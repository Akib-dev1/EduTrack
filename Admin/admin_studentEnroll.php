<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin | Student Enrollment</title>
    <link rel="stylesheet" href="CSS/admin.css" />
    <link rel="stylesheet" href="CSS/admin_enrollment.css" />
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
      <div class="sidebar-bottom">
        <button>
          <i class="fa-solid fa-arrow-right-from-bracket"></i>Sign Out
        </button>
      </div>
    </nav>
    <div class="main-content">
      <header>
        <h4>Operations / <span>Student Enrollment</span></h4>
        <div class="user-box">
          <div class="user-logo">AU</div>
          <div class="logo-text">
            <h4>Admin User</h4>
            <p>Main Campus</p>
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

          <button type="button" class="en-primary-button">
            <i class="fa-solid fa-plus" aria-hidden="true"></i>
            Enroll Student
          </button>
        </div>

        <!-- Summary Cards -->
        <div class="en-cards">
          <div class="en-card">
            <div class="en-card-text">
              <h2 class="en-card-title">Active Batches</h2>
              <p class="en-card-number">1</p>
              <p class="en-card-note">Batches with active enrollments</p>
            </div>

            <div class="en-card-icon">
              <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
            </div>
          </div>

          <div class="en-card">
            <div class="en-card-text">
              <h2 class="en-card-title">Active Enrollments</h2>
              <p class="en-card-number">1</p>
              <p class="en-card-note">1 student currently enrolled</p>
            </div>

            <div class="en-card-icon">
              <i class="fa-solid fa-user-check" aria-hidden="true"></i>
            </div>
          </div>

          <div class="en-card">
            <div class="en-card-text">
              <h2 class="en-card-title">Monthly Fees</h2>
              <p class="en-card-number">৳1,500</p>
              <p class="en-card-note">Total fees from active enrollments</p>
            </div>

            <div class="en-card-icon">
              <i class="fa-solid fa-money-bill-wave" aria-hidden="true"></i>
            </div>
          </div>

          <div class="en-card">
            <div class="en-card-text">
              <h2 class="en-card-title">Ended Enrollments</h2>
              <p class="en-card-number">1</p>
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
            <option value="physics-morning-a">Physics Morning A</option>
            <option value="math-pioneer-01">Math Pioneer Batch 01</option>
          </select>

          <select
            id="enrollment-status"
            class="en-select en-status-select"
            aria-label="Filter enrollments by status"
          >
            <option value="">All Statuses</option>
            <option value="active">Active</option>
            <option value="ended">Ended</option>
          </select>

          <p class="en-filter-note">
            <span class="en-blue-dot" aria-hidden="true"></span>
            1 active · 1 ended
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

              <tbody>
                <!-- Active Enrollment -->
                <tr>
                  <td>
                    <div class="en-student">
                      <div class="en-avatar" aria-hidden="true">RU</div>
                      <div>
                        <p class="en-student-name">Rahim Uddin</p>
                        <p class="en-student-id">STU-2026-081</p>
                      </div>
                    </div>
                  </td>

                  <td>
                    <div class="en-batch-name">
                      <span>Physics</span>
                      <span>Morning A</span>
                    </div>
                  </td>

                  <td>
                    <span class="en-course">HSC Physics</span>
                  </td>

                  <td>
                    <time datetime="2026-01">Jan 2026</time>
                  </td>

                  <td>Ongoing</td>

                  <td class="en-fee-column">৳1,500</td>

                  <td>
                    <span class="en-status en-status-active">
                      <span class="en-status-dot"></span>
                      Active
                    </span>
                  </td>

                  <td>
                    <div class="en-actions">
                      <button type="button" class="en-edit-button">
                        Edit Dates
                      </button>

                      <button type="button" class="en-end-button">
                        End Enrollment
                      </button>
                    </div>
                  </td>
                </tr>

                <!-- Ended Enrollment -->
                <tr class="en-soft-row">
                  <td>
                    <div class="en-student">
                      <div class="en-avatar en-avatar-light">TH</div>
                      <div>
                        <p class="en-student-name">Tanvir Hasan</p>
                        <p class="en-student-id">STU-2025-119</p>
                      </div>
                    </div>
                  </td>

                  <td>
                    <div class="en-batch-name">
                      <span>Math Pioneer</span>
                      <span>Batch 01</span>
                    </div>
                  </td>

                  <td>
                    <span class="en-course">SSC Math</span>
                  </td>

                  <td>
                    <time datetime="2025-01">Jan 2025</time>
                  </td>

                  <td>
                    <time datetime="2025-12">Dec 2025</time>
                  </td>

                  <td class="en-fee-column">৳1,200</td>

                  <td>
                    <span class="en-status en-status-ended">
                      <span class="en-status-dot" aria-hidden="true"></span>
                      Ended
                    </span>
                  </td>

                  <td>
                    <div class="en-actions">
                      <button type="button" class="en-reenroll-button">
                        Re-enroll
                      </button>

                      <button type="button" class="en-edit-button">
                        Edit Dates
                      </button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="en-table-footer">Showing 2 enrollment records</div>
        </div>
      </div>
    </div>
    <!-- ENROLL STUDENT MODAL -->
    <div id="enrollModal" class="en-modal">
      <form id="enrollForm" class="en-modal-box">
        <div class="en-modal-top">
          <h3><i class="fa-solid fa-user-plus"></i> Enroll Student</h3>
          <button type="button" class="en-close" id="enroll-close">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <div class="en-modal-body">
          <div class="en-alert-error en-hidden" id="enrollConflict">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>
              <p class="en-alert-title">Conflict Detected</p>
              <p>This student is already enrolled in this batch.</p>
            </div>
          </div>

          <div class="en-field">
            <label for="enrollStudent">Select Student</label>
            <select id="enrollStudent" name="enrollStudent">
              <option value="" selected disabled>Select student</option>
              <option value="STU-2026-104">
                Ayesha Siddiqua (STU-2026-104)
              </option>
              <option value="STU-2026-081">Rahim Uddin (STU-2026-081)</option>
              <option value="STU-2025-119">Tanvir Hasan (STU-2025-119)</option>
            </select>
            <p class="en-error" id="enrollStudentErr"></p>
          </div>

          <div class="en-field">
            <label for="enrollBatch">Select Batch</label>
            <select id="enrollBatch" name="enrollBatch">
              <option value="" selected disabled>Select batch</option>
              <option value="physics-morning-a" data-fee="1500">
                Physics Morning A (HSC Physics)
              </option>
              <option value="math-pioneer-01" data-fee="1200">
                Math Pioneer Batch 01 (SSC Math)
              </option>
            </select>
            <p class="en-error" id="enrollBatchErr"></p>
          </div>

          <div class="en-field-row">
            <div class="en-field">
              <label for="enrollStart">Start Month</label>
              <input id="enrollStart" name="enrollStart" type="month" />
              <p class="en-error" id="enrollStartErr"></p>
            </div>

            <div class="en-field">
              <label for="enrollEnd"
                >End Month <span class="en-optional">(optional)</span></label
              >
              <input id="enrollEnd" name="enrollEnd" type="month" />
              <p class="en-hint">
                Leave blank if the enrollment continues indefinitely.
              </p>
              <p class="en-error" id="enrollEndErr"></p>
            </div>
          </div>

          <div class="en-fee-box">
            <i class="fa-solid fa-lock"></i>
            <div class="en-fee-text">
              <p class="en-fee-label">Agreed Monthly Fee</p>
              <p class="en-hint">
                Fee is copied from the batch and will not change later.
              </p>
            </div>
            <p class="en-fee-amount" id="enrollFee">৳1,500</p>
          </div>
        </div>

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
      <form id="editEnrollForm" class="en-modal-box">
        <div class="en-modal-top">
          <h3>
            <i class="fa-regular fa-calendar-check"></i> Edit Enrollment — Rahim
            Uddin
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
                value="Rahim Uddin (STU-2026-081)"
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
                value="Physics Morning A (HSC Physics)"
                readonly
              />
              <i class="fa-solid fa-lock"></i>
            </div>
          </div>

          <div class="en-field">
            <label>Agreed Fee</label>
            <div class="en-fee-readonly">
              <p class="en-fee-amount" id="editEnrollFee">৳1,500 / month</p>
              <p class="en-hint">Fee cannot be changed here.</p>
            </div>
          </div>

          <div class="en-field-row">
            <div class="en-field">
              <label for="editEnrollStart">Editable Start Month</label>
              <input
                id="editEnrollStart"
                name="editEnrollStart"
                type="month"
                value="2026-01"
              />
              <p class="en-error" id="editEnrollStartErr"></p>
            </div>

            <div class="en-field">
              <label for="editEnrollEnd">Editable End Month</label>
              <input
                id="editEnrollEnd"
                name="editEnrollEnd"
                type="month"
                value="2026-05"
              />
              <p class="en-error" id="editEnrollEndErr"></p>
            </div>
          </div>
        </div>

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

    <!-- END ENROLLMENT MODAL -->
    <div id="endEnrollModal" class="en-modal">
      <div class="en-modal-box">
        <div class="en-modal-body en-end-top">
          <div class="en-end-icon">
            <i class="fa-solid fa-triangle-exclamation"></i>
          </div>
          <div>
            <h3 class="en-end-title">End this enrollment?</h3>
            <p class="en-end-sub" id="endEnrollSub">
              PHYSICS MORNING A • RAHIM UDDIN
            </p>
          </div>
        </div>

        <div class="en-modal-body">
          <div class="en-end-message">
            Are you sure you want to end
            <strong>Rahim Uddin's</strong> enrollment in
            <strong>Physics Morning A</strong>? Future monthly charges will stop
            immediately. Past billing records will be preserved.
          </div>
        </div>

        <div class="en-modal-footer">
          <button
            type="button"
            class="en-btn en-btn-light"
            id="end-enroll-cancel"
          >
            Cancel
          </button>
          <button
            type="button"
            class="en-btn en-btn-danger"
            id="confirmEndButton"
          >
            <i class="fa-regular fa-circle-xmark"></i> End Enrollment
          </button>
        </div>
      </div>
    </div>

    <script src="JS/admin_studentEnroll.js"></script>
  </body>
</html>
