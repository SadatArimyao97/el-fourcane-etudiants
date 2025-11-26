<?php
session_start();
include 'config/db.php';
$msg = '';
if(isset($_POST['login'])){
    $email = $conn->real_escape_string($_POST['email']);
    $pass = $_POST['password'];
    $res = $conn->query("SELECT * FROM users WHERE email='{$email}'");
    if($res->num_rows > 0){
        $u = $res->fetch_assoc();
        if(password_verify($pass, $u['password'])){
            $_SESSION['user_id'] = $u['id'];
            $_SESSION['username'] = $u['username'];
            $_SESSION['profile'] = $u['profile'];
            header('Location: messages.php'); exit;
        } else $msg = 'Mot de passe incorrect';
    } else $msg = 'Email introuvable';
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Connexion</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="card">
    <h2>Connexion</h2>
    <p><?php echo $msg; ?></p>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Mot de passe" required><br>
        <button type="submit" name="login">Se connecter</button>
    </form>
    <p><a href="register.php">Créer un compte</a></p>
</div>
</body>
</html>