<?php
require_once 'includes/config.php';

$erreur = '';

// Si déjà connecté, rediriger vers index
if (isset($_SESSION['client'])) {
    header('Location: index.php');
    exit;
}

if ($_POST) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM clients WHERE email = '$email' AND password = '$password'";
    $resultat = $pdo->query($sql);
    $client = $resultat->fetch();
    
    if ($client) {
        $_SESSION['client'] = $client['id'];
        $_SESSION['client_nom'] = $client['nom'];
        header('Location: index.php');
        exit;
    } else {
        $erreur = 'Email ou mot de passe incorrect';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>
    <div class="login-box">
        <h2>Connexion</h2>
        
        <?php if ($erreur): ?>
            <p class="erreur"><?php echo $erreur; ?></p>
        <?php endif; ?>
        
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required><br><br>
            <input type="password" name="password" placeholder="Mot de passe" required><br><br>
            <button type="submit" class="gros-bouton">Se connecter</button>
        </form>
        
        <p style="margin-top:15px;">Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
    </div>
</body>
</html>