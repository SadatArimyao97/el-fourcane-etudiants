<?php
session_start();
include 'config/db.php';
$message = '';

if(isset($_POST['register'])){
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // upload profile
    $profile = 'default.png';
    if(isset($_FILES['profile']) && $_FILES['profile']['error'] === UPLOAD_ERR_OK){
        $ext = pathinfo($_FILES['profile']['name'], PATHINFO_EXTENSION);
        $name = uniqid('pf_').'.'. $ext;
        move_uploaded_file($_FILES['profile']['tmp_name'], __DIR__.'/uploads/'. $name);
        $profile = $name;
    }

    $sql = "INSERT INTO users (username,email,password,profile) VALUES ('{$username}','{$email}','{$password}','{$profile}')";
    if($conn->query($sql)){
        $message = 'Inscription réussie, connecte-toi.';
        header('Refresh:2; url=login.php');
    } else {
        $message = 'Erreur : email déjà utilisé.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>S'inscrire</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h2>Créer un compte</h2>
        <p><?php echo $message; ?></p>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="username" placeholder="Nom" required><br>
            <input type="email" name="email" placeholder="Email" required><br>
            <input type="password" name="password" placeholder="Mot de passe" required><br>
            <label>Photo de profil (optionnel)</label><br>
            <input type="file" name="profile" accept="image/*"><br>
            <button type="submit" name="register">S'inscrire</button>
        </form>
        <p><a href="login.php">J'ai déjà un compte</a></p>
    </div>
</body>
</html>