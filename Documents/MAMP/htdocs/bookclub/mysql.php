<?php
$host = 'mysql.cs179.org'; // mysql.cs179.org
$user = 'cs179'; // cs179
$password = 'cs179hw5'; // cs179hw5
$link = NULL;
$link = mysql_connect($host, $user, $password);
if (!$link) {
    die('Could not connect: ' . mysql_error());
}


//if($link) {echo 'Connected successfully';}
$db = mysql_select_db("cs179hw5", $link);
if (!$db) {
    die('Could not connect to db: ' . mysql_error());
}
?>
