<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

$conn = mysqli_connect("localhost", "root", "", "base_client");

if (!$conn) {
    die("<h2 style='color:red;'>Erreur connexion: " . mysqli_connect_error() . "</h2>");
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = $_POST['Mail_clt'] ?? '';
    $password = $_POST['Mot_clt'] ?? '';

    $sql    = "SELECT * FROM client WHERE Mail_Clt='$email' AND Mot_Clt='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['Id_Clt']  = $row['Id_Clt'];
        $_SESSION['No_Clt']  = $row['No_Clt'];
        $_SESSION['Pno_Clt'] = $row['Pno_Clt'];

        header("Location: index.php");
        exit();
    } else {
        $error = "❌ Email ou mot de passe incorrect !";
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
</head>
<body>
    <h2>Connexion</h2>

    <?php if ($error): ?>
        <p style="color:red;"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <label>Email :</label><br>
        <input type="email" name="Mail_clt" required><br><br>

        <label>Mot de passe :</label><br>
        <input type="password" name="Mot_clt" required><br><br>

        <button type="submit">Se connecter</button>
    </form>
</body>
</html>