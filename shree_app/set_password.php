<?php
include "config/db.php";

$password = "123456"; // change karo
$hash = password_hash($password, PASSWORD_DEFAULT);

echo $hash;