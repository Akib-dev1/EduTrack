<?php

// Validate the whole class before changing any attendance records.
function attendanceValues($rows)
{
    $statuses = $_POST["attendance"] ?? [];
    if (!$rows || !is_array($statuses) || count($statuses) !== count($rows)) {
        throw new InvalidArgumentException("Mark every student. Reload if the class list changed.");
    }
    foreach ($rows as $row) {
        $value = $statuses[$row["enrollment_id"]] ?? "";
        if (!in_array($value, ["present", "absent"], true)) {
            throw new InvalidArgumentException("Select Present or Absent for each student.");
        }
    }
    return $statuses;
}

function marksValues($rows, $total)
{
    $marks = $_POST["marks"] ?? [];
    if (!$rows || !is_array($marks) || count($marks) !== count($rows)) {
        throw new InvalidArgumentException("The class list changed. Reload the exam before saving.");
    }
    foreach ($rows as $row) {
        $id = $row["student_id"];
        $score = $marks[$id] ?? null;
        if ($score === "") {
            if ($row["obtained_marks"] !== null && ($_POST["clear"] ?? "") !== "yes") {
                throw new InvalidArgumentException("A saved mark would be cleared. Reload the exam to check it.");
            }
            continue;
        }
        if (!is_string($score) || !ctype_digit($score) || $score > $total) {
            throw new InvalidArgumentException("Enter a whole number from 0 to $total for STU-$id.");
        }
    }
    return $marks;
}

function saveClass($model, $teacherId, $page)
{
    $batchId = validId($_POST["batch"] ?? "");
    $action = $_POST["action"] ?? "";
    $model->begin();
    try {
        if (!$model->lockBatch($teacherId, $batchId)) {
            throw new InvalidArgumentException("Choose a batch assigned to you.");
        }

        if ($page === "attendance" && $action === "attendance") {
            $date = validDate($_POST["date"] ?? "");
            if ($date > date("Y-m-d")) {
                throw new InvalidArgumentException("Attendance cannot be recorded for future dates.");
            }
            $rows = $model->getRoster($teacherId, $batchId, $date, 0, true);
            $model->saveAttendance($date, attendanceValues($rows));
            $location = "attendance.php?batch=$batchId&date=$date";
            $message = "Attendance saved.";
        } elseif ($page === "exam-marks" && $action === "create") {
            $title = $_POST["title"] ?? "";
            $title = is_string($title) ? trim($title) : "";
            $date = validDate($_POST["date"] ?? "");
            $total = $_POST["total"] ?? "";
            if (mb_strlen($title) < 3 || mb_strlen($title) > 150) {
                throw new InvalidArgumentException("Enter a title between 3 and 150 characters.");
            }
            if (!is_string($total) || !ctype_digit($total) || $total < 1 || $total > 1000) {
                throw new InvalidArgumentException("Total marks must be a whole number from 1 to 1000.");
            }
            foreach ($model->getExams($teacherId, $batchId) as $existing) {
                if ($existing["exam_date"] === $date && strcasecmp($existing["title"], $title) === 0) {
                    throw new InvalidArgumentException("This batch already has that exam on this date.");
                }
            }
            $examId = $model->createExam($batchId, $title, $date, $total);
            $location = "exam-marks.php?batch=$batchId&exam=$examId";
            $message = "Exam created.";
        } elseif ($page === "exam-marks" && $action === "marks") {
            $examId = validId($_POST["exam"] ?? "");
            $exam = findExam($model->getExams($teacherId, $batchId), $examId);
            $rows = $model->getRoster($teacherId, $batchId, $exam["exam_date"], $examId, true);
            $model->saveMarks($examId, marksValues($rows, $exam["total_marks"]));
            $location = "exam-marks.php?batch=$batchId&exam=$examId";
            $message = "Marks saved.";
        } else {
            throw new InvalidArgumentException("Invalid action.");
        }
        $model->commit();
    } catch (Throwable $e) {
        $model->rollback();
        throw $e;
    }

    return ["success" => true, "message" => $message, "location" => $location];
}
