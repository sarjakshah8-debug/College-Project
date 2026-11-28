
<?php

require_once "config/database.php";

$database = new Database();

$conn = $database->connect();

if ($conn) {

    echo "<h2 style='color:green;'>Database Connected Successfully!</h2>";

    echo "<p>Database Name: visitor_slideshow</p>";

    echo "<p>PHP and MySQL are communicating correctly.</p>";

}

?>
