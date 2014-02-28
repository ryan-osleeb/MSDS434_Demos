<?
require_once("mysql.php");


$comment = $_POST['comment'];
$book_uid = $_POST['bookid'];
$id = rand(10,300);

// insert into table name(columns)
$sql = "INSERT INTO comments (book_uid, comment) 
				VALUES ('" . $book_uid . "','" . $comment . "')";
				$result = mysql_query($sql);
				if(!$result) { 
					echo "Fail " .  mysql_error() . "</br>"; 
				}
?>
