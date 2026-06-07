<?php

require_once __DIR__ . '/../import.class.php';

class UserForm
{
    private $conn;

    public function __construct()
    {
        $this->conn = Databash::Getconnection();
    }

    public function signup($data)
    {
        $hashedPassword = password_hash(
            $data['password'],
            PASSWORD_DEFAULT
        );

        $sql = "INSERT INTO user_info
                (First_Name, Last_Name, Email, Password, Gender, Mobile_No)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssssss",
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $hashedPassword,
            $data['gender'],
            $data['mobile']
        );

        return $stmt->execute();
    }

    public function login($data)
    {
        $sql = "SELECT * FROM user_info WHERE Email = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $data['email']);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return [
                "status" => false,
                "message" => "User not found"
            ];
        }

        $user = $result->fetch_assoc();

        if (!password_verify($data['password'], $user['Password'])) {
            return [
                "status" => false,
                "message" => "Wrong password"
            ];
        }

        return [
            "status" => true,
            "message" => "Login successful"
        ];
    }
}
