<?php
session_start();
session_destroy();
header("Location:merodress.php");
exit;
?>