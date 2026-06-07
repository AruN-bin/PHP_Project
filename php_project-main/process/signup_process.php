<?php

require_once '../import.class.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $firstname = trim($_POST['first_name']);
    $lastname  = trim($_POST['last_name']);
    $email     = trim($_POST['email_ID']);
    $password  = trim($_POST['password']);
    $gender    = trim($_POST['gender']);
    $mobile    = trim($_POST['mobile_no']);

    $result = User::signup(
        $_POST['first_name'],
        $_POST['last_name'],
        $_POST['email_ID'],
        $_POST['password'],
        $_POST['gender'],
        $_POST['mobile_no']
    );

    if ($result['success']) {

        echo "<h3 style='color:green'>";
        echo $result['message'];
        echo "</h3>";

        echo "New User ID : " . $result['id'];
    } else {

        echo "<h3 style='color:red'>";
        echo $result['message'];
        echo "</h3>";
    }

    Databash::CloseConnection();
}
