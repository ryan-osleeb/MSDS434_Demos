<?
require_once("mysql.php");

$id = rand(10,300);

//echo $title;
//echo $description;
//echo $id;

$sql = "DELETE FROM books";
				$result = mysql_query($sql);
				if(!$result) { 
					echo "Fail " .  mysql_error() . "</br>"; 
				}
$sql2 = "DELETE FROM comments";
				$result = mysql_query($sql2);
				if(!$result) { 
					echo "Fail " .  mysql_error() . "</br>"; 
				}

?>