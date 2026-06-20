<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['id'])) {
    echo "Not logged in";
    exit;
}

$user_id = $_SESSION['id'];

// Ajouter un message (POST)
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST['message']) && trim($_POST['message']) !== "") {

        $msg = $conn->real_escape_string($_POST['message']);

        $conn->query("INSERT INTO messages (user_id, sender, message) 
                      VALUES ($user_id, 'user', '$msg')");
    }

    // 🔥 ÉVITE LE RENVOI DU FORMULAIRE POST AU RECHARGEMENT
    header("Location: support.php");
    exit();
}

// Récupérer les messages
$msgs = $conn->query("SELECT * FROM messages 
                      WHERE user_id=$user_id 
                      ORDER BY created_at ASC");
?>

<html>
<head>
<style>
.chat-box {
    width: 400px;
    height: 450px;
    border: 1px solid #aaa;
    padding: 10px;
    overflow-y: scroll;
    border-radius: 10px;
}
.msg-user {
    background: #d1e7ff;
    padding: 8px;
    margin: 6px;
    border-radius: 6px;
    width: fit-content;
    max-width: 80%;
}
.msg-admin {
    background: #c8f7c5;
    padding: 8px;
    margin: 6px;
    border-radius: 6px;
    width: fit-content;
    max-width: 80%;
    margin-left: auto;
}

/* Background animé stylé */
body {
    margin: 0;
    padding: 0;
    height: 100vh;
    background: linear-gradient(135deg, #1a2a6c, #b21f1f, #fdbb2d);
    background-size: 400% 400%;
    animation: bgAnimation 10s ease infinite;
    font-family: Arial, sans-serif;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding-top: 20px;
}

@keyframes bgAnimation {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Titre */
h2 {
    background: linear-gradient(45deg, #4a90e2, #50c878);
    padding: 15px 25px;
    color: white;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
}

/* Boîte de chat améliorée */
.chat-box {
    width: 420px;
    height: 450px;
    background: white;
    border: none !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    padding: 15px;
    border-radius: 15px;
}

/* Messages de l'utilisateur */
.msg-user {
    background: #d8e9ff !important;
    font-size: 15px;
    border-left: 4px solid #4a90e2;
}

/* Messages admin */
.msg-admin {
    background: #dfffe2 !important;
    font-size: 15px;
    border-right: 4px solid #50c878;
}

/* Zone d’écriture */
textarea {
    border-radius: 10px;
    padding: 10px;
    border: 1px solid #aaa;
    font-size: 15px;
    outline: none;
    transition: 0.3s;
}

textarea:focus {
    border-color: #4a90e2;
    box-shadow: 0 0 5px rgba(74, 144, 226, 0.6);
}

/* Bouton envoyer */
button {
    padding: 10px 20px;
    background: #4a90e2;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 15px;
    margin-top: 5px;
    transition: 0.3s;
}

button:hover {
    background: #357ac9;
    transform: scale(1.03);
}

</style>
</head>

<body>

<h2>Customer Service</h2>

<div class="chat-box">
    <?php while ($m = $msgs->fetch_assoc()): ?>
        <div class="<?= $m['sender']=='user' ? 'msg-user' : 'msg-admin' ?>">
            <strong><?= $m['sender']=='user' ? 'Vous' : 'Admin' ?>:</strong><br>
            <?= htmlspecialchars($m['message']) ?><br>
            <small><?= $m['created_at'] ?></small>
        </div>
    <?php endwhile; ?>
</div>

<br>

<form method="POST">
    <textarea name="message" rows="3" cols="40" placeholder="Écrire un message..."></textarea><br>
    <button type="submit">Envoyer</button>
</form>

</body>
</html>
