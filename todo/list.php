<?
require_once("mysql.php");

$id = rand(10,300);

//echo $title;
//echo $author;
//echo $id;

$sql = "SELECT * FROM books";
				$result = mysql_query($sql);
				if(!$result) { 
					echo "Fail " .  mysql_error() . "</br>"; 
				}
?>
