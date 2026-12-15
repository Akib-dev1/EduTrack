<?php
session_start();
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin | Dashboard</title>
  <link rel="stylesheet" href="CSS/admin.css" />
  <link rel="stylesheet" href="CSS/admin_dashboard.css" />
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
    <div class="sidebar-bottom">
      <button>
        <i class="fa-solid fa-arrow-right-from-bracket"></i>Sign Out
      </button>
    </div>
  </nav>
  <div class="main-content">
    <header>
      <h4>Operations / <span>Overview</span></h4>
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
          <h3 class="heading">Academic Operations</h3>
          <p>
            Real-time supervision of faculty schedules, student cohorts, and
            course enrollments.
          </p>
        </div>
        <a href="admin_studentEnroll.html"><i class="fa-solid fa-plus"></i>New Enrollment</a>
      </div>
      <!-- Details Card -->
      <div class="detail-card-box">
        <div class="detail-card">
          <div class="card-title">
            <h5>Active Students</h5>
            <span><i class="fa-solid fa-user-group"></i></span>
          </div>
          <p>124</p>
          <div class="card-footer">
            <span>+12 this month</span>
            ·
            <span>96.8% attendance rate</span>
          </div>
        </div>
        <div class="detail-card">
          <div class="card-title">
            <h5>Faculty Teachers</h5>
            <span><i class="fa-brands fa-google-scholar"></i></span>
          </div>
          <p>8</p>
          <div class="card-footer">
            <span>4 Core Faculties</span>
            ·
            <span>100% active assignments</span>
          </div>
        </div>
        <div class="detail-card">
          <div class="card-title">
            <h5>Active Batches</h5>
            <span><i class="fa-solid fa-layer-group"></i></span>
          </div>
          <p>12</p>
          <div class="card-footer">
            <span>9 Weekday</span>
            ·
            <span>3 Weekend batches</span>
          </div>
        </div>
      </div>
      <!-- Summary Bar -->
      <div class="summary-box">
        <div class="summary-item">
          <h5>Billing & Revenue</h5>
          <p>৳ 14.65 Lakh<span> / month</span></p>
        </div>

        <div class="summary-item">
          <h5>Capacity Occupancy</h5>
          <div class="occupancy-box">
            <p>88.5%</p>
            <div class="progress-bar">
              <span></span>
            </div>
          </div>
        </div>

        <div class="summary-item">
          <h5>Average Batch Size</h5>
          <p>24.8<span> students / batch</span></p>
        </div>
        <p class="campus-text">Main Campus · Spring 2025</p>
      </div>

      <!-- Batches Table -->
      <div class="batch-box">
        <div class="batch-top">
          <div class="batch-text">
            <h4>Active Batches Overview</h4>
            <p>
              Continuous tracking of schedule timings, assigned faculty, and
              cohort capacity.
            </p>
          </div>

          <div class="table-tools">
            <div class="search-box">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input
                type="search"
                placeholder="Search batch, instructor, subject..."
                aria-label="Search batches" />
            </div>

            <button type="button" class="filter-button">
              <i class="fa-solid fa-sliders"></i>
              Filter
            </button>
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

            <tbody>
              <tr>
                <td class="batch-name">HSC-25 Physics<br />Alpha</td>
                <td>General<br />Physics</td>
                <td>Prof. Anisur<br />Rahman</td>
                <td>
                  <div class="schedule-text">
                    <span>Sun, Tue, Thu</span>
                    <span>4:00 - 5:30 PM</span>
                  </div>
                </td>
                <td class="enrollment-text">28 <span>/ 30</span></td>
                <td><span class="status active">Active</span></td>
                <td>
                  <div class="action-box">
                    <button type="button" class="detail-btn">Details</button>
                  </div>
                </td>
              </tr>

              <tr>
                <td class="batch-name">Medical Bio<br />Core</td>
                <td>Medical<br />Biology</td>
                <td>Farhana Yasmin</td>
                <td>
                  <div class="schedule-text">
                    <span>Sun, Wed</span>
                    <span>3:00 - 5:00 PM</span>
                  </div>
                </td>
                <td class="enrollment-text">18 <span>/ 20</span></td>
                <td><span class="status upcoming">Upcoming</span></td>
                <td>
                  <div class="action-box">
                    <button type="button" class="detail-btn">Details</button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div id="batchDetailsModal" class="bd-modal">
    <a href="#" class="bd-backdrop" aria-label="Close details"></a>

    <div class="bd-modal-box" role="dialog" aria-labelledby="bdTitle">
      <div class="bd-modal-top">
        <h3 id="bdTitle">Batch Details</h3>
        <button id="detailsModalClose" class="bd-close" aria-label="Close">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <div class="bd-modal-body">
        <div class="bd-field">
          <p class="bd-label">Batch Name</p>
          <p class="bd-value bd-value-strong">HSC-25 Physics Alpha</p>
        </div>

        <div class="bd-field-row">
          <div class="bd-field">
            <p class="bd-label">Course</p>
            <p class="bd-value">General Physics</p>
          </div>
          <div class="bd-field">
            <p class="bd-label">Assigned Teacher</p>
            <p class="bd-value">Prof. Anisur Rahman</p>
          </div>
        </div>

        <div class="bd-field">
          <p class="bd-label">Weekly Schedule</p>
          <p class="bd-value">Sunday, Tuesday, Thursday: 4:00 - 5:30 PM</p>
        </div>

        <div class="bd-field-row">
          <div class="bd-field">
            <p class="bd-label">Monthly Fee</p>
            <p class="bd-value">৳ 3,000</p>
          </div>
          <div class="bd-field">
            <p class="bd-label">Status</p>
            <p class="bd-value">
              <span class="bd-status active">Active</span>
            </p>
          </div>
        </div>

        <div class="bd-field">
          <p class="bd-label">Enrollment</p>
          <div class="bd-value bd-enrollment">
            <div class="bd-enrollment-text">
              <span>28 <small>/ 30 students</small></span>
              <span class="bd-seats">2 seats left</span>
            </div>
            <div class="bd-progress">
              <span style="width: 93.3%"></span>
            </div>
          </div>
        </div>
      </div>

      <div class="bd-modal-footer">
        <a href="admin_courses-batches.html" class="bd-button bd-button-dark">Edit Batch</a>
      </div>
    </div>
  </div>
  <script src="JS/admin_dashboard.js"></script>
</body>

</html>