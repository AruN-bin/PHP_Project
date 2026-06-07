<?php

require 'import.class.php';

$auth = new AuthController();

$result = $auth->login($_POST);

echo $result["message"];
