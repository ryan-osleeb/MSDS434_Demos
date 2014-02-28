<?
require_once("mysql.php");

$title = $_POST['title'];
$author = $_POST['author'];
$url = $_POST['image_url'];

// insert into table name(columns)
$sql = "INSERT INTO books (title,author,image_url) 
				VALUES ('" . $title . "','" . $author . "','" . $url . "')";
				$result = mysql_query($sql);
				if(!$result) { 
					echo "Fail " .  mysql_error() . "</br>"; 
				}
?>
