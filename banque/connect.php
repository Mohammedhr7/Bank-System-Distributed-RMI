<?php
include 'bd.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $form_type = $_POST['form_type'];

    if ($form_type == 'employe') {
        // Process teacher signup form
        $nom = htmlspecialchars($_POST['em_nom']);
        $prenom = htmlspecialchars($_POST['em_prenom']);
        $email = htmlspecialchars($_POST['em_email']);
        $identifiant = htmlspecialchars($_POST['em_identifiant']);
        $domain = htmlspecialchars($_POST['em_domain']);
        $password = htmlspecialchars($_POST['em_password']);
        $confirm_password = htmlspecialchars($_POST['em_confirm_password']);

        $errors = [];

        
        if (empty($domain)) {
            $errors[] = "Le domaine est requis.";
        }
       
        if ($password !== $confirm_password) {
            $errors[] = "Les mots de passe ne correspondent pas.";
            echo "Les mots de passe ne correspondent pas.";
        }

        if (empty($errors)) {
            
            echo "!!!!!!!!";
            $sql = "INSERT INTO utilisateur (nom, prenom, email, login, passwrd,idDomaine) 
                    VALUES ('$nom', '$prenom', '$email', '$identifiant', '$password', '$domain')";

            if ($conn->query($sql) === TRUE) {
                echo "Inscription réussie pour l'empluye!";
            } else {
                echo "Erreur: " . $sql . "<br>" . $conn->error;
            }
        } 
    } elseif ($form_type == 'client') {
        // Process student signup form
        $student_nom = htmlspecialchars($_POST['cl_nom']);
        $student_prenom = htmlspecialchars($_POST['cl_prenom']);
        $student_email = htmlspecialchars($_POST['cl_email']);
                $student_email = htmlspecialchars($_POST['cl_numbanque']);
        $student_identifiant = htmlspecialchars($_POST['cl_identifiant']);
        $student_password = htmlspecialchars($_POST['cl_password']);
        $student_confirm_password = htmlspecialchars($_POST['cl_confirm_password']);
     
        $errors = [];
        echo $student_password;
        if ($student_password !== $student_confirm_password) {
            $errors[] = "Les mots de passe ne correspondent pas.";
            echo "Les mots de passe ne correspondent pas.";
        }

        if (empty($errors)) {
            
            
            $sql = "INSERT INTO utilisateur (nom, prenom, email, login, passwrd) 
                    VALUES ('$client_nom', '$client_prenom', '$client_email','$client_numbanque', '$client_identifiant', '$client_password')";

            if ($conn->query($sql) === TRUE) {
                echo "Inscription réussie pour l'employe!";
            } else {
                echo "Erreur: " . $sql . "<br>" . $conn->error;
            }
        } 
    } 
} else {
    echo "Invalid request method.";
}

$conn->close();
?>
