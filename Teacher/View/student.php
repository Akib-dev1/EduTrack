<?php if (!isset($page)) exit(); ?>
<td><strong class="student-id"></strong></td>
<td>
  <div class="person">
    <span class="mini-avatar" aria-hidden="true"></span>
    <span><strong class="student-name"></strong>
      <?php if ($page !== "students") { ?><small hidden>On leave</small><?php } ?>
    </span>
  </div>
</td>
