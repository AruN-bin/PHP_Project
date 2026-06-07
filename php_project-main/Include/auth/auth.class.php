<?php

require_once __DIR__ . '/../import.class.php';
class AuthController
{
    private $user;

    public function __construct(userform $user)
    {
        $this->user = $user;
    }

    // SIGNUP
    public function signup($data)
    {
        $result = $this->user->create($data);

        return [
            "status" => $result,
            "message" => $result
                ? "Signup successful"
                : "Signup failed"
        ];
    }

    // LOGIN
    public function login($data)
    {
        $user = $this->user->findByEmail($data["email"]);

        if (!$user) {
            return [
                "status" => false,
                "message" => "User not found"
            ];
        }

        if (!password_verify($data["password"], $user["Password"])) {
            return [
                "status" => false,
                "message" => "Wrong password"
            ];
        }

        Session::set('user', [
            'id'    => $user['id'],
            'email' => $user['Email']
        ]);

        return [
            "status" => true,
            "message" => "Login successful"
        ];
    }

    // LOGOUT
    public function logout()
    {
        Session::destroy();

        return [
            "status" => true,
            "message" => "Logged out"
        ];
    }
}
