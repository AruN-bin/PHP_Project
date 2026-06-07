<?php

require_once '../import.class.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $result = User::login(
        $_POST['email'],
        $_POST['password']
    );

    if ($result['success']) {

        echo "<h3 style='color:green'>";
        echo $result['message'];
        echo "</h3>";

        echo "<pre>";
        print_r($result['data']);
        echo "</pre>";
    } else {

        echo "<h3 style='color:red'>";
        echo $result['message'];
        echo "</h3>";
    }

    Databash::CloseConnection();
}
