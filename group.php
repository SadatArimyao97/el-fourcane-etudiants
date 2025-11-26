<?php
session_start();
include 'config/db.php';
if(!isset($_SESSION['user_id'])) header('Location: login.php');
$gid = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$res = $conn->query("SELECT * FROM groups WHERE id={$gid}");
if($res->num_rows==0) { echo 'Groupe introuvable'; exit; }
$group = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><link rel="stylesheet" href="style.css"><title>Groupe - <?php echo htmlspecialchars($group['name']); ?></title></head>
<body>
<div class="topbar"><a href="groups.php">Retour</a> | <a href="messages.php">Fil</a> | <a href="logout.php">Déconnexion</a></div>
<div class="container chat">
    <h2>Groupe: <?php echo htmlspecialchars($group['name']); ?></h2>
    <div id="gmessages" class="messages"></div>
    <form id="gform">
        <textarea id="gtext"></textarea>
        <button type="submit">Envoyer</button>
    </form>
</div>
<script>
const gid = <?php echo $gid; ?>;
const gform = document.getElementById('gform');
gform.addEventListener('submit', async (e)=>{
    e.preventDefault();
    const text = document.getElementById('gtext').value.trim();
    if(!text) return;
    await fetch('api/send_group_message.php', {method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({group_id:gid, message:text})});
    document.getElementById('gtext').value='';
});
async function fetchG(){
    const res = await fetch('api/fetch_group_messages.php?group_id='+gid);
    const data = await res.json();
    document.getElementById('gmessages').innerHTML = data.map(m=>`<div class="msg"><img src="uploads/${m.profile}" class="mini"> <b>${m.username}</b>: ${m.message} <br><small>${m.created_at}</small></div>`).join('');
}
setInterval(fetchG,1500); fetchG();
</script>
</body>
</html>
