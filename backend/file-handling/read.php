<?php

$file = "file.txt";

if (file_exists($file)) {

    $content = file_get_contents($file);

    echo "<h2>File Content</h2>";

    echo nl2br($content);

} else {

    echo "File not found";
}

?>