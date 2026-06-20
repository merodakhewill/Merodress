<html>
    <head>
     <link rel="stylesheet" href="globalprodstyle.css">
    </head>
    <body>
        <div class="contA">
         <div class="contA1">
            <img src="Copilot_20251106_155651.png" alt="logo" width="200" height="130">
            <nav>
            <div class="group"><hr class="verti1"><button onclick="showPage('Childry')" class="Kidd">Children</button><hr class="verti2"></div><br /><br /><br />
            <div class="group"><hr class="verti1"><button onclick="showPage('Youthy')" class="Kidd">Youths</button><hr class="verti2"></div><br /><br /><br />
            <div class="group"><hr class="verti1"><button onclick="showPage('Adulty')" class="Kidd">Adults</button><hr class="verti2"></div><br /><br /></nav>
            <a href="merodress.php" class="home">Home</a>
         </div>
         <div class="contA2">
            <div class="contA2i">
            <button class="first"></button>
            <button class="second"></button>
            <button class="third"></button>
            <button class="fourth"></button>
            <button class="fifth"></button>
            <hr class="hor"></div>
            <div class="contA2ii">
                <?php
                 $category = isset($_GET['category']) ? $_GET['category'] : '';
                 $subcategory = isset($_GET['subcategory']) ? $_GET['subcategory'] : '';
                 include 'adminGP.php';
                ?>
            </div>
         </div>
        </div>
        <script src="globalprodscript.js"></script>
    </body>
</html>