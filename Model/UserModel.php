<?php

require_once __DIR__ . "/db.php";

class UserModel extends Database
{
    public function loginUser($username, $password)
    {
        $sql = "SELECT id, full_name, username, password_hash,
                       role, is_active
                FROM users
                WHERE username = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("s", $username);

        $stmt->execute();

        $result = $stmt->get_result();

        $user = $result->fetch_assoc();

        $stmt->close();

        if ($user &&
            password_verify($password, $user["password_hash"]) &&
            $user["is_active"] == 1)
        {
            unset($user["password_hash"]);

            return $user;
        }

        return null;
    }

    public function getUserById($id)
    {
        $sql = "SELECT id, full_name, username, role, is_active
                FROM users
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt->execute();

        $result = $stmt->get_result();

        $user = $result->fetch_assoc();

        $stmt->close();

        return $user;
    }
}