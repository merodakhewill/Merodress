<html>
    <title>File Upload</title>
    <body>
        <form action="horsd.php" method="POST" enctype="multipart/form-data">
            Select file to upload:
            <input type="file" name="file" id="file">
            <input type="submit" value="Upload File" name="submit">
        </form>    
        <h2>Upload file info</h2>
        <ul>
            <li>File Name: <?php echo $_FILES['file']['name']; ?></li>
            <li>File Type: <?php echo $_FILES['file']['type']; ?></li>
            <li>File Size: <?php echo $_FILES['file']['size']; ?> bytes</li>
       </ul>
</body>
</html>
<?php
if($_FILES['file']['name'] != ""){
    copy($_FILES['file']['name'], "/var/www/html") or die("Could not copy file!");
}
else{
    die("No file specified!");
}
?>
