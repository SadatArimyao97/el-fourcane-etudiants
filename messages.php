<?php
session_start();
if(!isset($_SESSION['user_id'])) header('Location: login.php');
include 'config/db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Messagerie - El-Fourcane</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="topbar">
    <div class="user">
        <img src="uploads/<?php echo htmlspecialchars($_SESSION['profile']); ?>" class="avatar">
        <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
    </div>
    <div class="links">
        <a href="groups.php">Groupes</a>
        <a href="logout.php">Déconnexion</a>
    </div>
</div>

<div class="container chat">
    <div class="left">
        <h3>Fil général</h3>
        <div id="messages" class="messages"></div>
        <form id="sendForm">
            <textarea id="msgText" placeholder="Écris ton message..."></textarea>
            <button type="submit">Envoyer</button>
        </form>
    </div>

    <div class="right">
        <h3>Groupes</h3>
        <div id="groupList"></div>
        <p><a href="groups.php">Gérer les groupes</a></p>
    </div>
</div>

<script>
// envoyer message
const sendForm = document.getElementById('sendForm');
sendForm.addEventListener('submit', async (e)=>{
    e.preventDefault();
    const text = document.getElementById('msgText').value.trim();
    if(!text) return;
    await fetch('api/send_message.php', {method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({message:text})});
    document.getElementById('msgText').value='';
});

// polling messages every 2s
async function fetchMessages(){
    const res = await fetch('api/fetch_messages.php');
    const data = await res.json();
    const box = document.getElementById('messages');
    box.innerHTML = data.map(m=>{
        return `<div class="msg"><img src="uploads/${m.profile}" class="mini"> <b>${m.username}</b>: ${escapeHtml(m.message)} <br><small>${m.created_at}</small></div>`;
    }).join('');
    box.scrollTop = box.scrollHeight;
}

// fetch groups
async function fetchGroups(){
    const res = await fetch('api/fetch_groups.php');
    const data = await res.json();
    const gl = document.getElementById('groupList');
    gl.innerHTML = data.map(g=>`<div class="groupItem">${g.name} <button onclick="joinGroup(${g.id})">Rejoindre</button> <a href=\"group.php?id=${g.id}\">Ouvrir</a></div>`).join('');
}

function escapeHtml(unsafe) {
    return unsafe
         .replace(/&/g, "&amp;")
         .replace(/</g, "&lt;")
         .replace(/>/g, "&gt;")
         .replace(/\"/g, "&quot;")
         .replace(/'/g, "&#039;");
}

async function joinGroup(id){
    await fetch('api/join_group.php',{method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({group_id:id})});
    alert('Tu as rejoint le groupe');
}

setInterval(fetchMessages,2000);
setInterval(fetchGroups,5000);
fetchMessages(); fetchGroups();
</script>
</body>
</html>
