<?php

$message = "";

$file = "file.txt";

// WRITE / APPEND
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Write Data
    if (isset($_POST['write'])) {

        $text = trim(htmlspecialchars($_POST['text']));

        file_put_contents($file, $text);

        $message = "Data written successfully";
    }

    // Append Data
    if (isset($_POST['append'])) {

        $text = trim(htmlspecialchars($_POST['text']));

        file_put_contents(
            $file,
            $text . PHP_EOL,
            FILE_APPEND
        );

        $message = "Data appended successfully";
    }

    // Delete File
    if (isset($_POST['delete'])) {

        if (file_exists($file)) {

            unlink($file);

            $message = "File deleted successfully";

        } else {

            $message = "File does not exist";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Write File</title>
</head>
<body>

<h2>Write / Append / Delete File</h2>

<p><?php echo $message; ?></p>

<form method="POST">

    <textarea name="text" rows="5" cols="40"></textarea>

    <br><br>

    <button type="submit" name="write">
        Write Data
    </button>

    <button type="submit" name="append">
        Append Data
    </button>

    <button type="submit" name="delete">
        Delete File
    </button>

</form>

</body>
</html>