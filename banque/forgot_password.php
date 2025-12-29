<?php

include 'bd.php';
require 'vendor/autoload.php'; // Include Composer's autoloader

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['email1'])) {
        echo "Email is required.";
        exit;
    }

    $email = $_POST['email1'];
    $token = bin2hex(random_bytes(50)); // Generate a unique token

   

    // Check if email exists in the database
    $sql = "SELECT id FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        die("Echec de la preparation de la requet SQL: " . mysqli_error($conn));
    }
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        // Email exists, insert token into password_resets table
        $sql = "INSERT INTO password_resets (email, token) VALUES (?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) {
            die("Prepare failed: " . mysqli_error($conn));
        }
        mysqli_stmt_bind_param($stmt, "ss", $email, $token);
        if (mysqli_stmt_execute($stmt)) {
            // Send password reset email using PHPMailer
            $mail = new PHPMailer(true);
            try {
                // Server settings
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com'; // Set the SMTP server to send through
                $mail->SMTPAuth = true; // Enable SMTP authentication
                $mail->Username = ''; // SMTP username
                $mail->Password = ''; // SMTP password
                $mail->SMTPSecure = 'ssl'; // Enable TLS encryption, `ssl` also accepted
                $mail->Port = 465; // TCP port to connect to

                // Recipients
                $mail->setFrom('ktab email', 'admin');
                $mail->addAddress($email); // Add a recipient

                // Content
                $mail->isHTML(true); // Set email format to HTML
                $mail->Subject = 'Réinitialiser mot de passe';
                $mail->Body    = 'Clickez sur ce lien pour réinitialiser votre mot de passe: <a href="ktab chemin?token=' . $token . '">Réinitialiser mot de passe</a>';
                $mail->AltBody = 'Clickez sur ce lien pour réinitialiser votre mot de passe: ktab chemin' . $token;

                $mail->send();
                echo 'un lien de réinitialisation du mot de pass à votre adresse Email.';
            } catch (Exception $e) {
                echo "Le message n'a pas pu etre envoiyé.: {$mail->ErrorInfo}";
            }
        } else {
            echo "Echec de l'insersion du jeton: " . mysqli_stmt_error($stmt);
        }
    } else {
        echo "Aucun utilisateur avec cette adresse Email.";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>
