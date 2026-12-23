<?php

require_once __DIR__ . "/../../Model/db.php";

// Batch editing and enrollment use the same seat calculation.
class BatchModel extends Database
{
    public function hasSpace($batchId, $id, $start, $end, $capacity, $needed = 1)
    {
        if ($capacity === null) {
            return true;
        }

        if ($needed > $capacity) {
            return false;
        }

        // Ignore the row being edited. Only overlapping months use a seat.
        $sql = "SELECT start_month, end_month FROM enrollments
                WHERE batch_id = ? AND id <> ?
                AND (end_month IS NULL OR end_month >= ?)
                AND (? IS NULL OR start_month <= ?)
                ORDER BY start_month";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iisss", $batchId, $id, $start, $end, $end);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();

        // At each new start, release seats that ended in earlier months.
        $seats = [];
        while ($row = $result->fetch_assoc()) {
            foreach ($seats as $key => $lastMonth) {
                if ($lastMonth !== null && $lastMonth < $row["start_month"]) {
                    unset($seats[$key]);
                }
            }

            $seats[] = $row["end_month"];
            if (count($seats) + $needed > $capacity) {
                return false;
            }
        }

        return true;
    }
}
