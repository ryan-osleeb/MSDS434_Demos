<?
require_once("mysql.php");

$title = $_POST['title'];
$id = rand(10,300);

$sql = "DELETE FROM books
				WHERE '$title' = '" . $title . "'";
				$result = mysql_query($sql);
				if(!$result) { 
					echo "Fail " .  mysql_error() . "</br>"; 
				}
?>