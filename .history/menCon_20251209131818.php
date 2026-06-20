<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Menu Account</title>
    <style>
        /* Conteneur du menu */
        .menConn {
            position: fixed;
            top: 20px;
            right: 20px;
            width: 250px;
            padding: 20px;
            font-family: sans-serif;
            border-radius: 10px;
            background: linear-gradient(to right, rgba(6, 79, 225, 0.5), rgba(78, 179, 233, 0.8));
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            color: rgb(250, 247, 179);
        }

        .menConn a {
            display: block;
            margin: 10px 0;
            text-decoration: none;
            color: rgb(250, 247, 179);
            font-weight: bold;
            padding: 8px 12px;
            border-radius: 5px;
            transition: 0.3s;
        }

        .menConn a:hover {
            background: rgba(250, 247, 179, 0.2);
        }

        .menConn div.account-info {
            margin-bottom: 15px;
            padding: 10px;
            background: rgba(250, 247, 179, 0.1);
            border-radius: 8px;
        }

        .menConn div.account-info a.logout {
            display: inline-block;
            margin-top: 5px;
            font-size: 14px;
            color: rgb(250, 247, 179);
        }

        .menConn div.account-info a.logout:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="menConn">
<?php
if(isset($_SESSION['name'])) {
    echo "<div class='account-info'>";
    echo "Account<br><strong>".htmlspecialchars($_SESSION['name'])."</strong><br>";
    echo "<a href='logout.php' class='logout'>Logout</a>";
    echo "</div>";
} else {
    echo "<a href='login.php'>Login</a>";
}
?>
<a href="cart.php">Cart</a>
</div>

</body>
</html>
