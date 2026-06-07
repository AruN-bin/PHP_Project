<?php

require_once __DIR__ . '/../import.class.php';

class User
{
    public static function signup(
        $firstname,
        $lastname,
        $email,
        $password,
        $gender,
        $mobile
    ) {

        $conn = Databash::Getconnection();

        $checkSql = "SELECT ID FROM user_info WHERE Email = '$email'";
        $checkResult = $conn->query($checkSql);

        if (!$checkResult) {
            return [
                'success' => false,
                'message' => $conn->error
            ];
        }

        if ($checkResult->num_rows > 0) {
            return [
                'success' => false,
                'message' => 'Email already exists'
            ];
        }

        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO user_info
                (
                    First_Name,
                    Last_Name,
                    Email,
                    Password,
                    Gender,
                    Mobile_No
                )
                VALUES
                (
                    '$firstname',
                    '$lastname',
                    '$email',
                    '$password',
                    '$gender',
                    '$mobile'
                )";

        $result = $conn->query($sql);

        if (!$result) {
            return [
                'success' => false,
                'message' => $conn->error
            ];
        }

        return [
            'success' => true,
            'message' => 'Signup Successful',
            'id' => $conn->insert_id
        ];
    }

    public static function login($email, $password)
    {
        $conn = Databash::Getconnection();

        $sql = "SELECT * FROM user_info WHERE Email = '$email'";
        $result = $conn->query($sql);

        if (!$result) {
            return [
                'success' => false,
                'message' => $conn->error
            ];
        }

        if ($result->num_rows == 0) {
            return [
                'success' => false,
                'message' => 'Email not found'
            ];
        }

        $user = $result->fetch_assoc();

        if (!password_verify($password, $user['Password'])) {
            return [
                'success' => false,
                'message' => 'Incorrect Password'
            ];
        }
        return [
            'success' => true,
            'message' => 'Login Successful',
            'data' => $user
        ];
    }
}
