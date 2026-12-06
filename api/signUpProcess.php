<?php

require_once __DIR__ . "/../includes/connection.php";

appRequirePost();

$fname = appPost("f");
$lname = appPost("l");
$email = appPost("e");
$mobile = appPost("m");
$username = appPost("u");
$password = appPost("p");

if ($fname === "") {
    echo "Please Enter Your First Name";
} elseif (strlen($fname) > 20) {
    echo "Your First Name should be less than 20 Characters";
} elseif ($lname === "") {
    echo "Please Enter Your Last Name";
} elseif (strlen($lname) > 20) {
    echo "Your Last Name should be less than 20 Characters";
} elseif ($email === "") {
    echo "Please Enter Your Email";
} elseif (strlen($email) > 100) {
    echo "Your Email should be less than 100 characters";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Your Email Address is Invalid";
} elseif ($mobile === "") {
    echo "Please Enter Your Mobile Number";
} elseif (strlen($mobile) !== 10) {
    echo "Your Mobile Number must contain 10 Characters";
} elseif (!preg_match('/^07[01245678][0-9]{7}$/', $mobile)) {
    echo "Your Mobile Number is Invalid";
} elseif ($username === "") {
    echo "Please Enter Your Username";
} elseif (strlen($username) > 20) {
    echo "Your Username should be less than 20 characters";
} elseif (strlen($password) < 8) {
    echo "Your Password must contain at least 8 characters";
} elseif (strlen($password) > 72) {
    echo "Your Password is too long";
} else {
    if (!appRateLimit("signup:" . appClientIp(), 5, 3600)) {
        echo "Too many sign-up attempts. Please try again later.";
        exit();
    }

    $exists = Database::fetchOne(
        "SELECT `id` FROM `user` WHERE `email` = ? OR `mobile` = ? OR `username` = ? LIMIT 1",
        [$email, $mobile, $username]
    );

    if ($exists) {
        echo "This Email, Mobile or Username is Already Exists";
        exit();
    }

    Database::iud(
        "INSERT INTO `user`
            (`fname`, `lname`, `email`, `mobile`, `username`, `password`, `status`, `user_type_id`)
         VALUES (?, ?, ?, ?, ?, ?, 1, 2)",
        [$fname, $lname, $email, $mobile, $username, appHashPassword($password)]
    );

    echo "Success";
}
