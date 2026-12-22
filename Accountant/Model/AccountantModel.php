<?php

require_once __DIR__ . "/../../Model/db.php";

class AccountantModel extends Database
{
    // Keep ended enrollments so earlier bills can still be collected.
    public function getEnrollments()
    {
        $sql = "SELECT e.id, e.student_id, u.full_name, b.name AS batch_name,
                       e.agreed_monthly_fee, e.start_month, e.end_month
                FROM enrollments e
                JOIN users u ON u.id = e.student_id
                JOIN batches b ON b.id = e.batch_id
                ORDER BY u.full_name, u.id, b.name, e.id";

        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    // Add receipts first, so each enrollment contributes its fee only once.
    public function getMonthlyFees($month)
    {
        $sql = "SELECT e.id, e.student_id, e.batch_id, u.full_name, u.phone,
                       b.name AS batch_name, e.agreed_monthly_fee,
                       COALESCE(receipts.paid, 0) AS paid
                FROM enrollments e
                JOIN users u ON u.id = e.student_id
                JOIN batches b ON b.id = e.batch_id
                LEFT JOIN (
                    SELECT enrollment_id, SUM(amount) AS paid
                    FROM payments WHERE billing_month = ?
                    GROUP BY enrollment_id
                ) receipts ON receipts.enrollment_id = e.id
                WHERE e.start_month <= ? AND (e.end_month IS NULL OR e.end_month >= ?)
                ORDER BY u.full_name, b.name, e.id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sss", $month, $month, $month);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getPreviousDue($month)
    {
        // Stop before the selected month. If enrollment ended earlier, count its last month too.
        $sql = "SELECT COALESCE(SUM(
                    IF(e.end_month < ?, TIMESTAMPDIFF(MONTH, e.start_month, e.end_month) + 1,
                       TIMESTAMPDIFF(MONTH, e.start_month, ?))
                    * e.agreed_monthly_fee -
                    (SELECT COALESCE(SUM(p.amount), 0) FROM payments p
                     WHERE p.enrollment_id = e.id AND p.billing_month < ?
                       AND p.billing_month >= e.start_month
                       AND (e.end_month IS NULL OR p.billing_month <= e.end_month))
                ), 0) AS due
                FROM enrollments e WHERE e.start_month < ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss", $month, $month, $month, $month);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc()["due"];
    }

    public function getPayments($month = null)
    {
        $sql = "SELECT p.id, p.billing_month, p.payment_date, p.amount, p.method,
                       p.reference_no, collector.full_name AS collected_by,
                       e.student_id, e.batch_id, e.agreed_monthly_fee,
                       student.full_name, b.name AS batch_name, totals.paid
                FROM payments p
                JOIN (
                    SELECT enrollment_id, billing_month, SUM(amount) AS paid
                    FROM payments GROUP BY enrollment_id, billing_month
                ) totals ON totals.enrollment_id = p.enrollment_id
                        AND totals.billing_month = p.billing_month
                JOIN enrollments e ON e.id = p.enrollment_id
                JOIN batches b ON b.id = e.batch_id
                JOIN users student ON student.id = e.student_id
                JOIN users collector ON collector.id = p.collected_by
                WHERE (? IS NULL OR p.billing_month = ?)
                ORDER BY p.payment_date DESC, p.id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $month, $month);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getBalance($id, $month, $skipPayment = 0)
    {
        // When editing a receipt, only the other payments count toward the limit.
        $sql = "SELECT e.student_id, e.agreed_monthly_fee,
                       COALESCE(SUM(p.amount), 0) AS paid, MAX(p.payment_date) AS last_date
                FROM enrollments e
                LEFT JOIN payments p ON p.enrollment_id = e.id
                      AND p.billing_month = ? AND p.id <> ?
                WHERE e.id = ? AND e.start_month <= ?
                      AND (e.end_month IS NULL OR e.end_month >= ?)
                GROUP BY e.id, e.student_id, e.agreed_monthly_fee";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("siiss", $month, $skipPayment, $id, $month, $month);
        $stmt->execute();
        $bill = $stmt->get_result()->fetch_assoc();
        if (!$bill) {
            throw new InvalidArgumentException("No enrollment covers this billing month.");
        }

        $bill["remaining"] = max(0, toPaisa($bill["agreed_monthly_fee"]) - toPaisa($bill["paid"]));
        return $bill;
    }

    public function getPayment($id)
    {
        $stmt = $this->conn->prepare("SELECT enrollment_id, billing_month FROM payments WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $payment = $stmt->get_result()->fetch_assoc();
        if (!$payment) {
            throw new InvalidArgumentException("Payment not found. Reload the payment history.");
        }
        return $payment;
    }

    public function savePayment($payment, $accountantId)
    {
        $id = $payment["id"];
        $enrollment = $payment["enrollment"];
        $month = $payment["month"];
        $date = $payment["date"];
        $amount = $payment["amount"];

        $this->conn->begin_transaction();
        try {
            // Only one accountant can check and change this enrollment at a time.
            $stmt = $this->conn->prepare("SELECT id FROM enrollments WHERE id = ? FOR UPDATE");
            $stmt->bind_param("i", $enrollment);
            $stmt->execute();
            $stmt->store_result();
            $stmt->close();

            $bill = $this->getBalance($enrollment, $month, $id);
            if (!$id && $bill["student_id"] != $payment["student"]) {
                throw new InvalidArgumentException("Select a batch belonging to this student.");
            }
            if (toPaisa($amount) > $bill["remaining"]) {
                throw new InvalidArgumentException("The maximum payment is " . money($bill["remaining"]) . ".");
            }

            if ($id) {
                $sql = "UPDATE payments SET amount = ?, payment_date = ? WHERE id = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("ssi", $amount, $date, $id);
                $stmt->execute();
            } else {
                $sql = "INSERT INTO payments (enrollment_id, billing_month, amount, payment_date,
                                              method, reference_no, collected_by)
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("isssssi", $enrollment, $month, $amount, $date,
                                  $payment["method"], $payment["reference"], $accountantId);
                $stmt->execute();
                $id = $stmt->insert_id;
            }

            $this->conn->commit();
            return $id;
        } catch (Throwable $e) {
            $this->conn->rollback();
            throw $e;
        }
    }
}
