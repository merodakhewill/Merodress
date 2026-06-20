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
