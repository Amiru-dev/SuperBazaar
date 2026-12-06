<?php

require_once __DIR__ . "/../includes/userAuth.php";
require_once __DIR__ . "/../includes/connection.php";

appRequirePost();

$user = $_SESSION["u"];
$userId = (int) $user["id"];

$fname = appPost("f");
$lname = appPost("l");
$mobile = appPost("m");
$no = appPost("n");
$line1 = appPost("l1");
$line2 = appPost("l2");

if ($fname === "") {
    echo "Please Enter Your First Name";
} elseif (strlen($fname) > 20) {
    echo "Your First Name Should Be Less Than 20 Characters";
} elseif ($lname === "") {
    echo "Please Enter Your Last Name";
} elseif (strlen($lname) > 20) {
    echo "Your Last Name Should Be Less Than 20 Characters";
} elseif ($mobile === "") {
    echo "Please Enter Your Mobile";
} elseif (strlen($mobile) !== 10 || !preg_match('/^07[01245678][0-9]{7}$/', $mobile)) {
    echo "Your Mobile Number is Invalid";
} elseif ($no === "") {
    echo "Please Enter Your Address No";
} elseif (strlen($no) > 10) {
    echo "Your Address No should be less than 10 Characters";
} elseif ($line1 === "") {
    echo "Please Enter Your Address Line 01";
} elseif (strlen($line1) > 50) {
    echo "Your Address Line 01 should be less than 50 Characters";
} elseif ($line2 === "") {
    echo "Please Enter Your Address Line 02";
} elseif (strlen($line2) > 50) {
    echo "Your Address Line 02 should be less than 50 Characters";
} else {
    $taken = Database::fetchOne(
        "SELECT `id` FROM `user` WHERE `mobile` = ? AND `id` <> ? LIMIT 1",
        [$mobile, $userId]
    );

    if ($taken) {
        echo "This Mobile Number is Already Exists";
        exit();
    }

    Database::iud(
        "UPDATE `user`
         SET `fname` = ?, `lname` = ?, `mobile` = ?, `no` = ?, `line_1` = ?, `line_2` = ?
         WHERE `id` = ?",
        [$fname, $lname, $mobile, $no, $line1, $line2, $userId]
    );

    $row = Database::fetchOne("SELECT * FROM `user` WHERE `id` = ?", [$userId]);

    if ($row) {
        $_SESSION["u"] = appUserSessionData($row);
    }

    echo "Success";
}
