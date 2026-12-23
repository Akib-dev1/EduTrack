<?php
require_once __DIR__ . "/Controller/DashboardController.php";
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin | Dashboard</title>
  <link rel="stylesheet" href="CSS/admin.css" />
  <link rel="stylesheet" href="CSS/admin_dashboard.css?v=3" />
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
        <div class="links active">
          <a href="admin_dashboard.php"><i class="fa-solid fa-table-cells-large"></i> Dashboard</a>
        </div>
        <div class="links">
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
    <form class="sidebar-bottom" action="../Controller/LogoutController.php" method="POST">
      <button type="submit">
        <i class="fa-solid fa-arrow-right-from-bracket"></i>Sign Out
      </button>
    </form>
  </nav>
  <div class="main-content">
    <header>
      <h4>Operations / <span>Overview</span></h4>
      <div class="user-box">
        <div class="user-logo" id="adminInitials" aria-hidden="true"></div>
        <div class="logo-text">
          <h4 id="adminName"><?php echo htmlspecialchars($_SESSION["full_name"]); ?></h4>
          <p>Administrator</p>
        </div>
      </div>
    </header>
    <!-- Main Page -->
    <div class="content">
      <div class="page-top">
        <div class="page-text">
          <h3 class="heading">Academic Operations</h3>
          <p>
            Review this month’s enrollments, attendance, and billing.
          </p>
        </div>
        <a href="admin_studentEnroll.php#new"><i class="fa-solid fa-plus"></i>New Enrollment</a>
      </div>
      <p id="dashboardMessage" role="status">Loading dashboard…</p>
      <!-- Details Card -->
      <div class="detail-card-box">
        <div class="detail-card">
          <div class="card-title">
            <h5>Active Students</h5>
            <span><i class="fa-solid fa-user-group"></i></span>
          </div>
          <p id="studentCount">—</p>
          <div class="card-footer">
            <span id="enrolledCount">—</span>
            ·
            <span id="attendanceRate">—</span>
          </div>
        </div>
        <div class="detail-card">
          <div class="card-title">
            <h5>Active Teachers</h5>
            <span><i class="fa-brands fa-google-scholar"></i></span>
          </div>
          <p id="teacherCount">—</p>
          <div class="card-footer">
            <span id="assignedCount">—</span>
            ·
            <span id="unassignedCount">—</span>
          </div>
        </div>
        <div class="detail-card">
          <div class="card-title">
            <h5>Active Batches</h5>
            <span><i class="fa-solid fa-layer-group"></i></span>
          </div>
          <p id="batchCount">—</p>
          <div class="card-footer">
            <span id="upcomingCount">—</span>
            ·
            <span id="inactiveCount">—</span>
          </div>
        </div>
      </div>
      <!-- Summary Bar -->
      <div class="summary-box">
        <div class="summary-item">
          <h5>Billing & Revenue</h5>
          <p><strong id="monthlyFees">—</strong> <span>billed</span></p>
          <p><strong id="monthlyPaid">—</strong> <span>paid</span></p>
        </div>

        <div class="summary-item">
          <h5>Capacity Occupancy</h5>
          <div class="occupancy-box">
            <p id="occupancy">—</p>
            <div class="progress-bar">
              <span id="occupancyBar"></span>
            </div>
          </div>
          <p><span id="capacityNote"></span></p>
        </div>

        <div class="summary-item">
          <h5>Average Active Batch Size</h5>
          <p><strong id="averageSize">—</strong><span> students / batch</span></p>
        </div>
        <p class="summary-month" id="currentMonth">—</p>
      </div>

      <!-- Batches Table -->
      <div class="batch-box">
        <div class="batch-top">
          <div class="batch-text">
            <h4>Batches Overview</h4>
            <p>
              Enrollment counts for the current month.
            </p>
          </div>

          <div class="table-tools">
            <div class="search-box">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input
                id="batchSearch" type="search" disabled
                placeholder="Search batch, instructor, subject..."
                aria-label="Search batches" />
            </div>

            <select id="batchFilter" class="filter-button" aria-label="Filter batches by status" disabled>
              <option value="current">Active &amp; upcoming</option>
              <option value="all">All statuses</option>
              <option value="active">Active</option>
              <option value="upcoming">Upcoming</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
        </div>

        <div class="table-box">
          <table class="batch-table">
            <thead>
              <tr>
                <th>Batch Name</th>
                <th>Course /<br />Subject</th>
                <th>Faculty<br />Instructor</th>
                <th>Assigned<br />Schedule</th>
                <th>Enrollment</th>
                <th>Status</th>
                <th class="action-heading">Actions</th>
              </tr>
            </thead>

            <tbody id="batchRows"></tbody>
          </table>
          <p id="batchMessage" role="status"></p>
          <template id="batchRow">
            <tr>
              <td class="batch-name"></td>
              <td class="course-name"></td>
              <td class="teacher-name"></td>
              <td><div class="schedule-text"></div></td>
              <td class="enrollment-text"><strong></strong> <span></span></td>
              <td><span class="status"></span></td>
              <td>
                <div class="action-box">
                  <button type="button" class="detail-btn">Details</button>
                </div>
              </td>
            </tr>
          </template>
        </div>
      </div>
    </div>
  </div>
  <div id="batchDetailsModal" class="bd-modal">
    <div class="bd-backdrop"></div>

    <div class="bd-modal-box" role="dialog" aria-labelledby="bdTitle">
      <div class="bd-modal-top">
        <h3 id="bdTitle">Batch Details</h3>
        <button id="detailsModalClose" class="bd-close" aria-label="Close">
          &times;
        </button>
      </div>

      <div class="bd-modal-body">
        <div class="bd-field">
          <p class="bd-label">Batch Name</p>
          <p class="bd-value bd-value-strong" id="detailName"></p>
        </div>

        <div class="bd-field-row">
          <div class="bd-field">
            <p class="bd-label">Course</p>
            <p class="bd-value" id="detailCourse"></p>
          </div>
          <div class="bd-field">
            <p class="bd-label">Assigned Teacher</p>
            <p class="bd-value" id="detailTeacher"></p>
          </div>
        </div>

        <div class="bd-field">
          <p class="bd-label">Weekly Schedule</p>
          <p class="bd-value" id="detailSchedule"></p>
        </div>

        <div class="bd-field-row">
          <div class="bd-field">
            <p class="bd-label">Monthly Fee</p>
            <p class="bd-value" id="detailFee"></p>
          </div>
          <div class="bd-field">
            <p class="bd-label">Status</p>
            <p class="bd-value">
              <span class="status" id="detailStatus"></span>
            </p>
          </div>
        </div>

        <div class="bd-field">
          <p class="bd-label">Enrollment</p>
          <div class="bd-value bd-enrollment">
            <div class="bd-enrollment-text">
              <span><strong id="detailCount"></strong> <small id="detailCapacity"></small></span>
              <span class="bd-seats" id="detailSeats"></span>
            </div>
            <div class="bd-progress">
              <span id="detailBar"></span>
            </div>
          </div>
        </div>
      </div>

      <div class="bd-modal-footer">
        <a id="editBatch" href="admin_courses-batches.php" class="bd-button bd-button-dark">Edit Batch</a>
      </div>
    </div>
  </div>
  <script src="JS/admin_dashboard.js?v=3"></script>
</body>

</html>
