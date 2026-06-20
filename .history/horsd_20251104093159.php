<!DOCTYPE html>
<html>
<head>
    <title>File Upload</title>
</head>
<body>
    <form action="" method="POST" enctype="multipart/form-data">
        <label>Select file to upload:</label><br>
        <input type="file" name="file" id="file" required><br><br>
        <input type="submit" value="Upload File" name="submit">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        if (!empty($_FILES['file']['name'])) {
            $upload_dir = "C:/MAMP/htdocs/Merodress/uploads/"; // dossier où enregistrer
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true); // crée le dossier s'il n'existe pas
            }

            $file_tmp = $_FILES['file']['tmp_name'];
            $file_name = basename($_FILES['file']['name']);
            $destination = $upload_dir . $file_name;

            if (move_uploaded_file($file_tmp, $destination)) {
                echo "<h2>Upload file info</h2>";
                echo "<ul>";
                echo "<li>File Name: " . htmlspecialchars($_FILES['file']['name']) . "</li>";
                echo "<li>File Type: " . htmlspecialchars($_FILES['file']['type']) . "</li>";
                echo "<li>File Size: " . htmlspecialchars($_FILES['file']['size']) . " bytes</li>";
                echo "</ul>";
            } else {
                echo "<p style='color:red;'>Error: Could not upload file!</p>";
            }
        } else {
            echo "<p style='color:red;'>No file specified!</p>";
        }
    }
    ?>
</body>
</html>