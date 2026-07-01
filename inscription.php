<?php
require_once 'includes/config.php';

$erreur = '';
$succes = '';

if ($_POST) {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Vérifier si l'email existe déjà
    $sql = "SELECT COUNT(*) FROM clients WHERE email = '$email'";
    $resultat = $pdo->query($sql);
    $nb = $resultat->fetchColumn();
    
    if ($nb > 0) {
        $erreur = 'Cet email est déjà utilisé.';
    } else {
        // Insérer le nouveau client
        $sql = "INSERT INTO clients (nom, email, password) VALUES ('$nom', '$email', '$password')";
        $pdo->query($sql);
        
        $succes = 'Inscription réussie ! <a href="connexion.php">Connectez-vous</a>';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>
    <div class="login-box">
        <h2>Inscription</h2>
        
        <?php if ($erreur): ?>
            <p class="erreur"><?php echo $erreur; ?></p>
        <?php endif; ?>
        
        <?php if ($succes): ?>
            <p style="color:green; font-weight:bold;"><?php echo $succes; ?></p>
        <?php else: ?>
            <form method="POST">
                <input type="text" name="nom" placeholder="Nom complet" required><br><br>
                <input type="email" name="email" placeholder="Email" required><br><br>
                <input type="password" name="password" placeholder="Mot de passe" required><br><br>
                <button type="submit" class="gros-bouton">S'inscrire</button>
            </form>
            
            <p style="margin-top:15px;">Déjà un compte ? <a href="connexion.php">Se connecter</a></p>
        <?php endif; ?>
    </div>
</body>
</html>