<?php

require_once __DIR__ . "/../includes/connection.php";

use PHPMailer\PHPMailer\PHPMailer;

require __DIR__ . "/../vendor/phpmailer/Exception.php";
require __DIR__ . "/../vendor/phpmailer/PHPMailer.php";
require __DIR__ . "/../vendor/phpmailer/SMTP.php";

appRequirePost();

$email = appPost("e");
$genericResponse = "If that email is registered, a password reset link has been sent.";

if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Please Enter a Valid Email";
    exit();
}

if (!appRateLimit("forgot:" . appClientIp(), 5, 3600)) {
    echo "Too many reset requests. Please try again later.";
    exit();
}

$user = Database::fetchOne(
    "SELECT `id`, `fname` FROM `user` WHERE `email` = ? AND `status` = 1 LIMIT 1",
    [$email]
);

// Always return the same response so this endpoint cannot be used to
// discover which email addresses have accounts.
if (!$user) {
    echo $genericResponse;
    exit();
}

$token = bin2hex(random_bytes(32));
$tokenHash = hash("sha256", $token);

Database::iud(
    "UPDATE `user`
     SET `v_code` = ?, `v_code_expires` = DATE_ADD(NOW(), INTERVAL 1 HOUR)
     WHERE `id` = ?",
    [$tokenHash, (int) $user["id"]]
);

$resetUrl = rtrim((string) APP_URL, "/") . "/resetPassword.php?vcode=" . urlencode($token);

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USER;
    $mail->Password = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port = SMTP_PORT;

    $mail->setFrom(SMTP_USER, "SuperBazaar");
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = "Reset your SuperBazaar password";
    $mail->Body = '<table style="width: 100%;">
        <tbody>
            <tr>
                <td align="center">
                    <table style="max-width: 600px;">
                        <tr>
                            <td align="center">
                                <span style="font-size: 40px; font-weight: bold; color: black;">SuperBazaar</span>
                                <hr>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <h1 style="font-size: 25px; line-height: 45px; font-weight: 600;" align="center">
                                    Reset Your Password</h1>
                                <p style="margin-bottom: 24px;" align="center">
                                    You can change your password by clicking the button below. This link expires in one hour.
                                </p>
                                <div style="text-align: center;">
                                    <a href="' . htmlspecialchars($resetUrl, ENT_QUOTES, "UTF-8") . '"
                                        style="text-decoration: none; display: inline-block; border-radius: 8px; background-color: blue; color: white; padding: 15px 28px; font-weight: 600">
                                        <span>Reset Password</span>
                                    </a>
                                </div>
                                <p style="margin-top: 24px;">If you did not ask to reset your password, you can ignore this
                                    email.</p>
                                <hr>
                            </td>
                        </tr>
                        <tr>
                            <td align="center">
                                <p style="font-weight: 600;">&copy; 2024 SuperBazaar.lk || All Rights Reserved</p>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>';

    $mail->send();
} catch (Throwable $ex) {
    error_log("Password reset email failed: " . $ex->getMessage());
}

echo $genericResponse;
