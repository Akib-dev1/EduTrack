<?php

require_once __DIR__ . "/../../Model/UserModel.php";

// Keep the admin-only delete action separate from the shared login model.
class AdminUserModel extends UserModel
{
    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}
