

<?php
include 'bd.php';

    if (isset($_POST['token']) && isset($_POST['password']) && isset($_POST['confirm_password'])) {
    $token = $_POST['token'];
    $password2 = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password2 !== $confirm_password) {
        echo "Les mots de passe ne corespondent pas.";
        exit;
    }

    

    // Validate token again
    $sql = "SELECT email FROM password_resets WHERE token = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $token);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        
        // Token is valid, update password
        mysqli_stmt_bind_result($stmt, $email);
        mysqli_stmt_fetch($stmt);

        

        // Update the user's password in the users table
        $sql = "UPDATE utilisateur SET passwrd = ? WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $password2, $email);
        if (mysqli_stmt_execute($stmt)) {
            echo "Votre mot de passe a été réinitialiser avec succes .";
            
        } else {
            echo "Echec de la mise a jour de mot de passe.";
        }
    } else {
        echo "Jeton non valide ou expiré.";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>
