<?
require_once("mysql.php");

$comment = $_POST['comment'];
$id = rand(10,300);

//echo $comment;

$sql = "INSERT INTO comments (comment) 
				VALUES ('" . $comment . "')";
				$result = mysql_query($sql);
				if(!$result) { 
					echo "Fail " .  mysql_error() . "</br>"; 
				}
?>