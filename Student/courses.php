<?php
$page = "courses";
require_once __DIR__ . "/Controller/StudentController.php";
require __DIR__ . "/View/header.php";
?>

<div class="welcome-row">
  <div>
    <h1>My Courses</h1>
    <p>Review your batches, teachers, and assigned schedules.</p>
  </div>
  <div class="filters"><button type="button" id="refresh-data">Refresh</button></div>
</div>

<section class="panel">
  <div class="panel-heading">
    <div>
      <h2>Course Enrollments</h2>
      <p>Your enrollment periods and agreed monthly fees.</p>
    </div>
    <div class="filters">
      <label for="course-filter">Enrollment status
        <select id="course-filter">
          <option value="all">All courses</option>
          <option value="active">Active</option>
          <option value="upcoming">Upcoming</option>
          <option value="ended">Ended</option>
        </select>
      </label>
    </div>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>COURSE / SUBJECT</th>
          <th>BATCH NAME</th>
          <th>FACULTY INSTRUCTOR</th>
          <th>ASSIGNED SCHEDULE</th>
          <th>MONTHLY FEE</th>
          <th>ENROLLED</th>
          <th>STATUS</th>
        </tr>
      </thead>
      <tbody id="courses-table"></tbody>
    </table>
    <p class="empty" id="courses-empty" role="status">Loading courses…</p>
    <template id="course-row">
      <tr>
        <td></td>
        <td><strong></strong><small class="subtext" hidden></small></td>
        <td></td><td></td><td></td><td></td>
        <td><span class="status"></span><small class="subtext" hidden>On leave</small></td>
      </tr>
    </template>
  </div>
</section>

<?php require __DIR__ . "/View/footer.php"; ?>
