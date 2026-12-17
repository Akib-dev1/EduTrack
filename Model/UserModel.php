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

        if (
            $user &&
            password_verify($password, $user["password_hash"]) &&
            $user["is_active"] == 1
        ) {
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
    public function getAllUsers()
    {
        $sql = "SELECT id, full_name, username, phone,
                   role, is_active
            FROM users
            ORDER BY id DESC";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }


    public function usernameExists($username)
    {
        $sql = "SELECT id FROM users WHERE username = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("s", $username);

        $stmt->execute();

        $stmt->store_result();

        $exists = $stmt->num_rows > 0;

        $stmt->close();

        return $exists;
    }


    public function createUser(
        $fullName,
        $username,
        $phone,
        $role,
        $password,
        $status
    ) {
        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $sql = "INSERT INTO users
            (full_name, username, phone, role,
             password_hash, is_active)
            VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "sssssi",
            $fullName,
            $username,
            $phone,
            $role,
            $passwordHash,
            $status
        );

        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }


    public function updateUser($id, $fullName, $phone)
    {
        $sql = "UPDATE users
            SET full_name = ?, phone = ?
            WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssi",
            $fullName,
            $phone,
            $id
        );

        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }


    public function updateUserStatus($id, $status)
    {
        $sql = "UPDATE users
            SET is_active = ?
            WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ii", $status, $id);

        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }
}
