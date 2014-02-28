<?
require_once("mysql.php");

$id = rand(10,300);

//echo $title;
//echo $description;
//echo $id;

// * means select everything
// would select just the title column $sql = "SELECT (title) FROM list";
$sql = "SELECT * FROM books";
				$result = mysql_query($sql);
				if(!$result) { 
					echo "Fail " .  mysql_error() . "</br>"; 
				}


$sql2 = "SELECT * FROM comments";
				$result_2 = mysql_query($sql2);
				if(!$result) { 
					echo "Fail " .  mysql_error() . "</br>"; 
				}
				
				

?>
