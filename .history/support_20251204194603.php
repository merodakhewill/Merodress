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
</style>
</head>

<body>

<h2>Service Client</h2>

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
