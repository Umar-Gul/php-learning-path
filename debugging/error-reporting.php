<?php

// SHOW ALL ERRORS (development mode)
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Error Reporting Enabled</h2>";

// intentional error
echo $undefinedVariable;

?>