<?php

require_once __DIR__ . "/../../Model/UserModel.php";

// Keep admin-only actions separate from the shared login model.
class AdminUserModel extends UserModel
{
    public function updateUserWithPassword($id, $fullName, $phone, $password)
    {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "UPDATE users SET full_name = ?, phone = ?, password_hash = ?
                WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssi", $fullName, $phone, $passwordHash, $id);
        $stmt->execute();
        $stmt->close();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}
