<?php
include 'bd.php';

session_start();



// Check if the user just logged in
if (isset($_POST['login']) && isset($_POST['passwrd'])) {
    echo "!!!!!!!!";
    $username = $_POST['login'];
    $passwrd = $_POST['passwrd'];
    echo "!!";
    // Perform database validation and fetch user data
    $query = "SELECT id,idEtat , email FROM utilisateur WHERE login = '$username' AND passwrd = '$passwrd'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        echo "!!!!!!!!";
        $user = mysqli_fetch_assoc($result);
         $_SESSION['email'] = $user['email'];
         $_SESSION['role'] = $user['idEtat'];
         $_SESSION['user_id'] = $user['id'];

        
        
        
        header('Location: index.php');
        exit();
    } else {
        // Handle invalid credentials
        $error = "identifiant ou mot de passe incorrecte";
    }
}

// Default role for guests
$userRole = isset($_SESSION['role']) ? $_SESSION['role'] : 'guest';

// Close connection





?>