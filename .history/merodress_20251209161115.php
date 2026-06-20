<!DOCTYPE html>
<html>
    <head>
      <title>Merodress shop</title>
      <link rel="stylesheet" href="stylemerodress.css"> 
      <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    </head>
    <body>
     <div class="container">
      <div class="item1 fade-on-scroll">
        <div class="coin" style="display:flex;">
          <img src="Copilot_20251106_155651.png" alt="logo" width="220" height="130" style="position: relative; top:-50px; left: -650px">
          <img src="Copilot_20250914_181926.png" alt="globe" width="90" height="80" style="position: relative; top:-23px; left: -250px;">
          <a href="globalproduct.php" class="shop"><span class="material-icons">shopping_cart</span></a>
          <a href="#" class="account" onclick="getForm()"><span class="material-icons" >app_registration</span></a>
          <a href="support.php" class="contact"><span class="material-icons">phone_enabled</span></a>
          <a href="#" class="menu" onclick="getMenu()"><span class="material-icons">menu</span></a>
        </div>
      </div>
      <div class="item2">
        <center>
        <h1 style="font-family: Arial; color: white; font-size: 100px" class="titw">WELCOME TO OUR SHOP</h1>
        <img src="Copilot_20251013_074726.png" alt="l2" width="800" style="position: absolute; z-index: -1; opacity: 1; margin-left: -400px; margin-top: -50px;" class="fadeLoop">
        <img src="Copilot_20251013_014849.png" alt="l1" width="40" style="padding:2px; position: absolute; margin-left: -400px; margin-top: 550px;">
        <textarea style="position:absolute; margin-left:-350px; margin-top: 553px; width:650px; height: 25px;font-size: larger; border: 1.5px solid hsl(206, 100%, 50%); border-radius: 20px; background-color:rgba(255, 255, 255, 0.847); outline: none; font-family: Arial, Helvetica, sans-serif; font-style: italic;" placeholder="Search your articles here" id="searchInput" onkeyup="searchProducts()"></textarea>
        <div id="searchResults"></div>
        </center>
      </div>
      <div class="item3 fade-on-scroll"></div>
     </div>
     <strong><h1 style="margin-top: 400px; color: white; font-size: 80px; font-family: Arial">Children</h1></strong>
     <div class="cont1">
      <div><img src="Copilot_20251013_001643.png" alt="photo1" width="100O" style="border: solid white; border-radius: 50px;"></div>
      <?php include 'admin.php'; ?>   
      <div></div><div></div><div></div><button onclick="window.location.href='globalproduct.php?category=Childry'">See more</button>
     </div>
     <strong><h1 style="margin-top: 100px; color: white; font-size: 80px; font-family: Arial">Youths</h1></strong>
     <div class="cont2">
      <div><img src="Copilot_20251013_002117.png" alt="photo1" width="100O" style="border: solid white; border-radius: 50px;"></div>
      <?php include 'admin2.php'; ?> 
      <div></div><div></div><div></div><button onclick="window.location.href='globalproduct.php?category=Youthy'">See more</button>
     </div>
     <strong><h1 style="margin-top: 100px; color: white; font-size: 80px; font-family: Arial">Adults</h1></strong>
     <div class="cont3">
      <div><img src="Copilot_20251013_002440.png" alt="photo1" width="100O" style="border: solid white; border-radius: 50px;"></div>
      <?php include 'admin3.php'; ?>
      <div></div><div></div><div></div><button onclick="window.location.href='globalproduct.php?category=Adulty'">See more</button>
     </div>
<div id="myForm">
  <div class="inForm">
    <h1 style="margin-top: -70px; margin-left: 80px;">Register</h1>
    <form method="POST" action="addCustomer.php">
      <label class="myName">Name:
        <input type="text" name="name" style="margin-left: 35px; border-radius: 20px; border: none; background-color: rgba(250, 247, 179, 0.7)" />
      </label><br />
      <label class="myPass">Password:
        <input type="text" name="password" style="margin-left: 6px; border-radius: 20px; border: none; background-color: rgba(250, 247, 179, 0.7); -webkit-text-security: disc; text-security: disc;" />
      </label><br />
      <label class="myEmail">Email:
        <input type="text" name="email" style="margin-left: 35px; border-radius: 20px; border: none; background-color: rgba(250, 247, 179, 0.7)" />
      </label><br />
      <button type="submit" class="myBut">Send</button>
    </form>
  </div>
</div>
<div class="menConn">
<?php
session_start();
if(isset($_SESSION['name'])) {
    // Si connecté → afficher compte + logout
    echo "<div class='account-info'>Account<br><strong>".htmlspecialchars($_SESSION['name'])."</strong><br>
          <a href='logout.php' class='logout'>Logout</a></div><br/>";
} else {
    // Si non connecté → afficher login
    ?>
    <form method="POST" action="login.php" class="login-form">
        <h3>Login</h3>
        Email:<br>
        <input type="email" name="email" required><br>
        Password:<br>
        <input type="password" name="password" required><br><br>
        <button type="submit" name="login">Login</button>
    </form>
<?php } ?>
<a href='cart.php' class="cart-link">Cart</a>

</div>
    <form method="POST" action="">
        <h3>Login</h3>
        <label>Email:</label><br>
        <input type="email" name="email" required><br>
        <label>Password:</label><br>
        <input type="password" name="password" required><br>
        <button type="submit" name="login">Login</button>
    </form>
    <?php
    // Traitement du login
    if(isset($_POST['login'])) {
        include('connect.php'); // inclure la connexion
        $email = $_POST['email'];
        $password = $_POST['password'];

        $result = $conn->query("SELECT * FROM customers WHERE email='$email'");
        if($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if(password_verify($password, $user['password'])) {
                $_SESSION['name'] = $user['name'];
                $_SESSION['id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                // Recharge la page pour afficher le menu connecté
                header("Location: " . $_SERVER['PHP_SELF']);
                exit;
            } else {
                echo "<p style='color:red;'>Wrong password</p>";
            }
        } else {
            echo "<p style='color:red;'>No email found</p>";
        }
    }

?>
<a href='cart.php' style="margin-left: 20px;">Cart</a>
</div>
<div class="contactUs">
  <h1>Contact Us</h1>
  <img src="tel.png" alt="phone" width="30" height="30" style="border-radius: 20px; border: solid white;"><p>+213 557245340</p><br />
  <img src="courr.png" alt="phone" width="30" height="30" style="border-radius: 20px; border: solid white;"><p>hosianabodjrenou@gmail.com</p><br />
</div>
  <script src="js2.js" ></script>
 </body>
</html>