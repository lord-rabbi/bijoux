<?php
require_once '../includes/config.php';

$erreur = '';

// Vérifier s'il y a un admin, sinon en créer un par défaut
$sql = "SELECT COUNT(*) FROM admins";
$resultat = $pdo->query($sql);
$nb_admin = $resultat->fetchColumn();

if ($nb_admin == 0) {
    $sql = "INSERT INTO admins (email, password) VALUES ('admin@gmail.com', '12345')";
    $pdo->query($sql);
}

if ($_POST) {
    $email = $_POST['email'];
    $pass = $_POST['password'];
    
    $sql = "SELECT * FROM admins WHERE email = '$email' AND password = '$pass'";
    $resultat = $pdo->query($sql);
    $admin = $resultat->fetch();
    
    if ($admin) {
        $_SESSION['admin'] = $admin['id'];
        header('Location: dashboard.php');
        exit;
    } else {
        $erreur = 'Identifiants incorrects';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Admin</title>
    <link rel="stylesheet" href="../css.css">
</head>
<body>
    <div class="login-box">
        <h2>Connexion Admin</h2>
        
        <?php if ($erreur): ?>
            <p class="erreur"><?php echo $erreur; ?></p>
        <?php endif; ?>
        
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required><br><br>
            <input type="password" name="password" placeholder="Mot de passe" required><br><br>
            <button type="submit" class="gros-bouton">Se connecter</button>
        </form>
    </div>
</body>
</html>