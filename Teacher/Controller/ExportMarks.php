<?php
if (!isset($exam)) exit();

function csvText($text)
{
    // Keep names and titles as plain text in spreadsheets.
    return preg_match('/^\s*[=+@-]/', $text) ? "'" . $text : $text;
}

header("Content-Type: text/csv; charset=utf-8");
header("Content-Disposition: attachment; filename=exam-$examId-marks.csv");
$file = fopen("php://output", "w");
echo "\xEF\xBB\xBF";
fputcsv($file, ["Batch", "Exam", "Date", "Student ID", "Name", "Marks", "Total", "Percentage"], ",", '"', "");
foreach ($rows as $row) {
    $mark = $row["obtained_marks"];
    $percentage = $mark === null ? "" : number_format($mark * 100 / $exam["total_marks"], 1) . "%";
    fputcsv($file, [
        csvText($batches[$batchId]["name"]), csvText($exam["title"]), $exam["exam_date"],
        "STU-" . $row["student_id"], csvText($row["full_name"]),
        $mark ?? "Not entered", $exam["total_marks"], $percentage
    ], ",", '"', "");
}
fclose($file);
