<? require_once("mysql.php"); 
   require_once("list.php");
?>
<html>
    <head>
        <title>B.B. Club Reading Suggestions</title>

        <link rel="stylesheet" href="lib/Bootstrap/bootstrap.min.css" />
        <link rel="stylesheet" href="lib/jQuery/jquery.ui.min.css" />
        <link rel="stylesheet" href="assets/todo.css" />
        
    </head>

    <body class="well">
        <div id="container">

            <div id="header"> B.B. Club Reading Suggestions </div>
            
            <div id="content">
            <div class="task-list" id="pending">
                <h3>Book Suggestions</h3>
            </div>

            <div class="task-list">
                <h3>Add a Book</h3>
                <form id="todo-form" method="get">
                    <input type="text" name="title" id="title" placeholder="Title" value=""/>
                    <input type="text" placeholder="author" id="author" name="author" value=""></textarea>
                    <input type="text" id="image" placeholder="image URL" />
                    <input type="button" class="btn btn-primary" id="add" value="Add Task"/>
                </form>
                
                <input type="button" id="clear" class="btn btn-primary" value="Clear All" />

                <div id="delete-div">
                    Drag Here to Delete
                </div>
			</div>
			</div>
			
            <script type="text/javascript" src="lib/Bootstrap/bootstrap.min.js"></script>
            <script type="text/javascript" src="lib/jQuery/jquery.min.js"></script>
            <script type="text/javascript" src="lib/jQuery/jquery.ui.min.js"></script>
            
            <script>
            	var data = JSON.parse(localStorage.getItem("todoData"));
				data = data || {};
				
				var todoinit = function () {

					<?
						while($row = mysql_fetch_array($result)) {
						  $id = $row['id'];
						  $title = $row['title'];
						  $author = $row['author']; 
						  echo "generateElement('".$id."','".$title."','".$author."');";
						  } 
					 ?>
				
					// Adding drop function to delete div
					$("#delete-div").droppable({
						drop: function(event, ui) {
							var element = ui.helper,
								css_id = element.attr("id"),
								id = css_id.replace("task-", ""),
								object = data[id];
				
							// Removing old element
							removeElement(object);
				
							// Update local storage
							delete data[id];
							localStorage.setItem("todoData", JSON.stringify(data));
				
							// Hiding Delete Area
							$("#delete-div").hide();
						}
					})
					
					
				
				};
				
				// This function creates the html that will add the tasks to the screen that are in local storage
				var generateElement = function(id,title,author,image){
				
					var wrapper;
				
					wrapper = $("<div />", {
						"class" : "todo-task",
						"id" : "task-" + id,
						"data" : id
					}).appendTo("#pending");
				
					$("<div />", {
						"class" : "header",
						"text": title
					}).appendTo(wrapper);
				
					/*$("<div />", {
						"class" : "todo-image",
						"text": params.image
					}).appendTo(wrapper);*/
				
					$("<div />", {
						"class" : "todo-author",
						"text": author
					}).appendTo(wrapper);
					
					$("<img />", {
						"class" : "todo-image",
						"src" : image
					}).appendTo(wrapper);
					
					$("<button />", {
						"type": button
					}).appendTo(wrapper);
						

				
					wrapper.draggable({
						start: function() {
							$("#delete-div").show();
						},
						stop: function() {
							$("#delete-div").hide();
						}
					});
				};
				
				// Remove task
				var removeElement = function (params) {
					$("#task-" + params.id).remove();
				};
				
				// Add Task Button: Stores user input in local storage and calls generateElement
				// ADD TO DB!!!
				var todoadd = function() {
					var inputs = $("#todo-form :input"),
						id, title, author, image;
				
					title = inputs[0].value;
					author = inputs[1].value;
					image = inputs[2].value;
				
					// check if the user input a title
					if (!title) {
						return;
					}
				
					// get a unique id
					id = new Date().getTime();
				
					// store new task into data variable
					data[id] = {
						id : id,
						title: title,
						image: image,
						author: author
					}
				
					// Saving element in local storage
					localStorage.setItem("todoData", JSON.stringify(data));
				
					// Generate Todo Element
					generateElement(id,title,author,image);
					
					// Reset Form
					inputs[0].value = "";
					inputs[1].value = "";
					inputs[2].value = "";
				};
				
				// DELETE FROM DB!!!!
				var todoclear = function () { 
					// clear data
					data = {};
					
					// clear browser data
					localStorage.setItem("todoData", JSON.stringify(data));
					$(".todo-task").remove();
				};
				
				// Comment Button: Stores user input in local storage and calls generateElement
				// ADD TO DB!!!
				var todocomment = function() {
					var inputs = $("#todo-form :input"),
						id, comment;
				
					comment = inputs[0].value;
					
				
					// check if the user input a title
					if (!comment) {
						return;
					}
				
					// get a unique id
					id = new Date().getTime();
				
					// store new task into data variable
					data[id] = {
						id : id,
						comment: comment
					}
				
					// Saving element in local storage
					localStorage.setItem("todoData", JSON.stringify(data));
				
					// Generate Todo Element
					generateElement(id,comment);
					
					// Reset Form
					inputs[0].value = "";
				};
            </script>

			<script type="text/javascript">
				$(document).ready(function(){
                	$("#clear").on("click", function() {
                		$.ajax({
							url: "list.php",
						})
  						.done(function() {
  							todoclear();
    						alert( "Data Deleted! " );
  						});
  					});
                });
                $(".todo-task").draggable();
                todoinit();
                
                $(document).ready(function(){
                	$("#add").on("click", function() {
                		var inputs = $("#todo-form :input"),
						id, title, author, image;
						title = inputs[0].value;
						author = inputs[1].value;
                		$.ajax({
							type: "POST",
							url: "add.php",
							data: { title: title, author: author }
						})
  						.done(function(  ) {
  							todoadd();
    						//alert( "Data Saved: " );
  						});
  					});
                });
                
                $(document).ready(function(){
                	$("#comment").on("click", function() {
                		var inputs = $("#todo-form :input"),
						id, comment;
						comment = inputs[0].value;
                		$.ajax({
							type: "POST",
							url: "comment.php",
							data: { comment:comment }
						})
  						.done(function(  ) {
  							todocomment();
    						//alert( "Data Saved: " );
  						});
  					});
                });
                
                $(document).ready(function(){
                	$("#clear").on("click", function() {
                		$.ajax({
							url: "delete.php",
						})
  						.done(function() {
  							todoclear();
    						//alert( "Data Deleted! " );
  						});
  					});
                });
            </script>

        </div>
    </body>
</html>
