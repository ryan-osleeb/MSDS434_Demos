<?
require_once("mysql.php");

$comment = $_POST['comment'];
$id = rand(10,300);

//echo $comment;
//echo $id

$sql = "INSERT INTO comments (id,comment) 
				VALUES ('" .$id. "', '" . $comment . "')";
				$result = mysql_query($sql);
				if(!$result) { 
					echo "Fail " .  mysql_error() . "</br>"; 
				}
?>