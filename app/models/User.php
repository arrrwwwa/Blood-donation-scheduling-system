<?php

class User
{
    private $db;

    public function __construct()
    {
        // Use the singleton
        $this->db = Database::getInstance()->getConnection();
    }


    /* CREATE USER */
    public function createUser($name, $age, $email, $role)
    {
        $sql = "INSERT INTO user (name, age, email, role) 
                VALUES (:name, :age, :email, :role)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":name"  => $name,
            ":age"   => $age,
            ":email" => $email,
            ":role" => $role
        ]);
    }

    /* GET ONE USER */
    public function getUserById($id)
    {
        $sql = "SELECT * FROM user WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([":id" => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /* GET ALL USERS */
    public function getAllUsers()
    {
        $stmt = $this->db->prepare("SELECT * FROM user ORDER BY id DESC");
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* UPDATE USER */
    public function updateUser($id, $name, $age, $email, $role)
    {
        $sql = "UPDATE user 
                SET name = :name, age = :age, email = :email, role = :role 
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":id"    => $id,
            ":name"  => $name,
            ":age"   => $age,
            ":email" => $email,
            ":role"   => $role
        ]);
    }

    /* DELETE USER */
    public function deleteUser($id)
    {
        $sql = "DELETE FROM user WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([":id" => $id]);
    }
}