<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>accueil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Les amis de EL FOURCANE</h1>
        <?php
        if(isset($_SESSION['user_id'])): ?>
        <p>Connecter en tant que <b><?php echo htmlspecialchars($_SESSION['username']); ?></b></p>
        <a href="messages.php" class="btn">Aller au chat</a>
        <a href="groups.php" class="btn">Groupes</a>
        <a href="logout.php" class="btn">Se deconnecter</a>
        <a href="register.php" class="btn">S'inscrire</a>
        <a href="login.php" class="btn">Se connecter</a>
        <?php endif; ?>
    </div>
</body>
</html>