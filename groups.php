<?php
session_start();
if(!isset($_SESSION['user_id'])) header('Location: login.php');
include 'config/db.php';
$uid = (int)$_SESSION['user_id'];
// fetch joined groups
$joinedRes = $conn->query("SELECT g.* FROM groups g JOIN group_members gm ON gm.group_id = g.id WHERE gm.user_id={$uid}");
$joined = [];
while($r=$joinedRes->fetch_assoc()) $joined[] = $r;
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><link rel="stylesheet" href="style.css"><title>Groupes</title></head>
<body>
<div class="topbar"><a href="messages.php">Retour</a> | <a href="logout.php">Déconnexion</a></div>
<div class="container">
    <h2>Groupes</h2>
    <div class="card">
        <h3>Créer un groupe</h3>
        <input id="groupName" placeholder="Nom du groupe">
        <button onclick="createGroup()">Créer</button>
    </div>

    <div class="card">
        <h3>Mes groupes</h3>
        <?php if(count($joined)==0) echo '<p>Tu n\'es membre d\'aucun groupe.</p>'; ?>
        <?php foreach($joined as $g): ?>
            <div class="groupItem">
                <strong><?php echo htmlspecialchars($g['name']); ?></strong>
                <a href="group.php?id=<?php echo $g['id']; ?>">Ouvrir</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<script>
async function createGroup(){
    const name = document.getElementById('groupName').value.trim();
    if(!name) return alert('Choisis un nom');
    const res = await fetch('create_group.php', {method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({name})});
    const j = await res.json();
    if(j.ok) { alert('Groupe créé'); location.reload(); }
}
</script>
</body>
</html>
