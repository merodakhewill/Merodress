<?php
session_start();
include 'connect.php';

// Liste des conversations
$users = $conn->query("
    SELECT DISTINCT customers.id, customers.name 
    FROM customers
    INNER JOIN messages ON messages.user_id = customers.id
");

// S'il y a un utilisateur sélectionné
if (isset($_GET['u'])) {
    $u = intval($_GET['u']);

    // Si admin envoie un message
    if (isset($_POST['admin_msg'])) {
        $msg = $conn->real_escape_string($_POST['admin_msg']);

        // Insertion du message
        $conn->query("INSERT INTO messages (user_id, sender, message) VALUES ($u, 'admin', '$msg')");

        // 🚀 Empêcher la répétition en cas de refresh
        header("Location: support_admin.php?u=" . $u);
        exit();
    }

    // Charger messages
    $msgs = $conn->query("SELECT * FROM messages WHERE user_id=$u ORDER BY created_at ASC");
}
?>
<html>
<head>
<title>Support Admin</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, rgba(6,79,225,0.25), rgba(78,179,233,0.25));
    margin: 0;
    padding: 20px;
}

/* TITRE PRINCIPAL */
h2 {
    text-align: center;
    font-size: 32px;
    font-weight: bold;
    text-transform: uppercase;
    animation: titleColor 4s infinite linear;
}

@keyframes titleColor {
    0%   { color: white; }
    33%  { color: rgb(250, 247, 179); }
    66%  { color: rgba(218, 241, 139, 1); }
    100% { color: white; }
}

/* TITRES SECONDAIRES */
h3 {
    font-size: 24px;
    margin-top: 30px;
    text-transform: uppercase;
    color: rgb(6,79,225);
}

/* LISTE DES UTILISATEURS */
ul {
    list-style: none;
    padding: 0;
}

ul li {
    background: white;
    margin: 8px 0;
    padding: 12px;
    border-radius: 8px;
    box-shadow: 0 0 8px rgba(0,0,0,0.1);
    transition: 0.3s;
}

ul li:hover {
    transform: scale(1.03);
    background: rgba(218,241,139,0.5);
}

/* LIENS */
a {
    text-decoration: none;
    font-size: 18px;
    color: rgb(6,79,225);
    font-weight: bold;
}

a:hover {
    text-decoration: underline;
}

/* MESSAGES */
p {
    background: white;
    padding: 10px 15px;
    border-radius: 8px;
    width: fit-content;
    max-width: 70%;
    box-shadow: 0 0 6px rgba(0,0,0,0.15);
    margin: 10px 0;
}

/* L'admin en bleu */
p strong {
    color: rgb(6,79,225);
}

/* ZONE DE TEXTE */
textarea {
    width: 95%;
    height: 100px;
    padding: 10px;
    font-size: 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
    margin-top: 10px;
    box-shadow: 0 0 6px rgba(0,0,0,0.1);
}

/* BOUTON */
button {
    padding: 12px 18px;
    background: linear-gradient(to right, rgb(6,79,225), rgb(78,179,233));
    color: white;
    border: none;
    border-radius: 8px;
    margin-top: 10px;
    cursor: pointer;
    font-size: 16px;
    font-weight: bold;
    transition: 0.2s;
}

button:hover {
    transform: scale(1.05);
}
</style>
ss
</head>
<body>

<h2>Service Client – Admin</h2>

<h3>Conversations</h3>
<ul>
<?php while ($u2 = $users->fetch_assoc()): ?>
    <li><a href="?u=<?= $u2['id'] ?>"><?= $u2['name'] ?></a></li>
<?php endwhile; ?>
</ul>

<?php if (isset($msgs)): ?>
    <h3>Messages</h3>
    <?php while ($m = $msgs->fetch_assoc()): ?>
        <p><strong><?= $m['sender'] ?>:</strong> <?= htmlspecialchars($m['message']) ?></p>
    <?php endwhile; ?>

    <form method="POST">
        <textarea name="admin_msg"></textarea><br>
        <button>Répondre</button>
    </form>
<?php endif; ?>

</body>
</html>
