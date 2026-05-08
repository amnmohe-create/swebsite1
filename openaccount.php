<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("localhost", "root", "", "base_client");

if (!$conn) {
    die("<h2 style='color:red;'>Erreur connexion: " . mysqli_connect_error() . "</h2>");
}

$nom      = $_POST['No_clt'];
$prenom   = $_POST['Pno_clt'];
$age      = $_POST['Age_clt'];
$wilaya   = $_POST['Wil_clt'];
$tel      = $_POST['Tel_clt'];
$adresse  = $_POST['Adr_clt'];
$email    = $_POST['Mail_clt'];
$password = $_POST['Mot_clt'];
$sexe     = $_POST['Sexe_clt'];

$sql = "INSERT INTO client (No_Clt, Pno_Clt, Age_Clt, Wil_Clt, Tel_Clt, Adr_Clt, Mail_Clt, Mot_Clt, Sexe_Clt)
        VALUES ('$nom','$prenom','$age','$wilaya','$tel','$adresse','$email','$password','$sexe')";

if (mysqli_query($conn, $sql)) {
    echo "<h2 style='color:green;'>✅ Compte créé avec succès !</h2>";
    echo "<a href='login.html'>Se connecter maintenant</a>";
} else {
    echo "<h2 style='color:red;'>❌ Erreur : " . mysqli_error($conn) . "</h2>";
}

mysqli_close($conn);
?>