<?
require_once("mysql.php");

$id = rand(10,300);

//echo $title;
//echo $author;
//echo $id;

$sql = "DELETE FROM list";
				$result = mysql_query($sql);
				if(!$result) { 
					echo "Fail " .  mysql_error() . "</br>"; 
				}
?>