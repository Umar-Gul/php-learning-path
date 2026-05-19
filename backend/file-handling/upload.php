<?php

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_FILES['image'])) {

        $fileName = $_FILES['image']['name'];

        $tmpName = $_FILES['image']['tmp_name'];

        $target = "uploads/" . $fileName;

        if (move_uploaded_file($tmpName, $target)) {

            $message = "Image uploaded successfully";

        } else {

            $message = "Upload failed";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Image</title>
</head>
<body>

<h2>Upload Image</h2>

<p><?php echo $message; ?></p>

<form method="POST" enctype="multipart/form-data">

    <input type="file" name="image">

    <br><br>

    <button type="submit">
        Upload
    </button>

</form>

</body>
</html>