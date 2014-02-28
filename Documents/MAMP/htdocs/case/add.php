<?
require_once("mysql.php");

$title = $_POST['title'];
$author = $_POST['author'];
$image = $_POST['image'];
$id = rand(10,300);

//echo $title;
//echo $author;
//echo $id;

$sql = "INSERT INTO books (id,title,author) 
				VALUES ('" . $id . "','" . $title . "','" . $author . "','".$image."')";
				$result = mysql_query($sql);
				if(!$result) { 
					echo "Fail " .  mysql_error() . "</br>"; 
				}
?>