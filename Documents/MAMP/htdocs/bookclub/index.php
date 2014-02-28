<? require_once("mysql.php"); 
   require_once("list.php");
?>
<html>
    <head>
        <title>B.B.'s Book Club</title>

        <link rel="stylesheet" href="lib/Bootstrap/bootstrap.min.css" />
        <link rel="stylesheet" href="lib/jQuery/jquery.ui.min.css" />
        <link rel="stylesheet" href="assets/read.css" />
        
    </head>

    <body class="well">
        <div id="container">

            <div id="header"> B.B.'s Book Club </div>
            
            <div id="content">
            <div class="task-list" id="pending">
                <h3>Reading Suggestions</h3>
            </div>

            <div class="task-list">
                <h3>Add a Book</h3>
                <form id="read-form" method="get">
                    <input type="text" name="title" id="title" placeholder="Title" value=""/>
                    <input type="text" placeholder="Author" id="author" name="author" value=""/>
                    <input type="url" placeholder="Book Image URL" id="image_url" name="image_url" value=""/>
                    <input type="button" class="btn btn-primary" id="add" value="Suggest Book"/>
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
            <script type="text/javascript" src="assets/read.js"></script>
            
            <script>
            	var read = read || {};
            	var data = JSON.parse(localStorage.getItem("readData"));
				data = data || {};
				
				// Initialize Page
				var readinit = function () {
				//runs through each element of database
					<?
						while($row = mysql_fetch_array($result)) {
						  $id = $row['uid'];
						  $title = $row['title'];
						  $author = $row['author'];
						  $url = $row['image']; 
						  echo "generateElement('".$id."','".$title."','".$author."','".$url."');";
						  } 
					 ?>
				// Pulls up the comments data information
					<?
						while($row = mysql_fetch_array($result_2)) {
						  $uid = $row['uid'];
						  $book_uid = $row['book_uid'];
						  $comment = $row['comment'];
						  echo "generateComment('".$uid."','".$book_uid."','".$comment."');";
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
							localStorage.setItem("readData", JSON.stringify(data));
				
							// Hiding Delete Area
							$("#delete-div").hide();
						}
					})
				
				};
				
				// This function creates the html that will add the tasks to the screen that are in local storage
				var generateElement = function(id,title,author,image_url){

					var wrapper;
				
					wrapper = $("<div />", {
						"class" : "read-task",
						"id" : "task-" + id,
						"data" : id
					}).appendTo("#pending");
				
					$("<div />", {
						"class" : "header",
						"text": "Favorite?"
					}).appendTo(wrapper);

					$("<input />", {
						"type" : "checkbox",
						"name" : "favorite",
						"id" : "checked"
					}).appendTo(wrapper);
				
					$("<div />", {
						"class" : "header",
						"text": "Title: " + title
					}).appendTo(wrapper);
				
					$("<div />", {
						"class" : "read-author",
						"text": "Author: " + author
					}).appendTo(wrapper);
					
					$("<img />", {
						"class" : "read-url",
						"src": image_url,
						"alt": "book cover"
					}).appendTo(wrapper);					
					
					//Add Comment Form
					
					var commentform = $("<form>", {
						"id" : "comment-form-" + id,
						"method" : "post",
					}).appendTo(wrapper);
					
					//Add Comment Box
					$("<input />", {
						"type" : "text",
						"id" : "comment",
						"placeholder" : "Add Comment"
					}).appendTo(commentform);

					$("<input />", {
						"type" : "button",
						"class" : "btn btn-primary",
						"id" : "Comment_" +id,
						"value" : "Comment",
						"onclick" : "commentDatabase("+id+");"
					}).appendTo(commentform);
	
					$("<div />", {
						"id" : "comment-section-" + id,
						"class" : "comment-section-" + id,
						"text": "Comment Section:"
					}).appendTo(wrapper);

					$("<input />", {
						"type" : "button",
						"class" : "btn btn-primary",
						"value" : "Comment Section",
						"onclick" : "$('#comment-section-" + id + "').toggle();"
					}).appendTo(wrapper);
										
					$("<input />", {
						"type" : "button1",
						"id": "clearBook",
						"class" : "btn btn-primary",
						"value" : "Delete Book",
						//"onclick" : "removeSingleElement("+id+","+title+");"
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
				
				var collectBookId = function(param) {
					bookid = param;
					}
				
				// Comment Button: Stores user input in local storage and calls generateElement
				// ADD TO DB!!!
				var comment = function(param) {
					var inputs = $("#comment-form-" + param + " :input"),
						id, bookid, comment;
				
					comment = inputs[0].value;
					bookid = param;
					
					// check if the user input a comment
					if (!comment) {
						return;
					}
				
					// get a unique id
					id = new Date().getTime();
				
					// store new task into data variable
					data[id] = {
						id: id,
						bookid: bookid,
						comment: comment
					}
				
					// Generate comment inside comment div, for specific book, need to still build generateComment 
					generateComment(id, bookid, comment);
					
					// Reset Form
					inputs[0].value = "";
				};				
				
				
				
				// Add Book Comment
				var generateComment = function(id, bookid, comment){
					
					var sectionname = "#comment-section-" + bookid;
					
					wrapper = $("<div />", {
						"class" : "comment-class",
						"id" : id,
						"text" : comment
					}).appendTo(sectionname);
					//}).appendTo("#comment-section-" + id + ");

				};
				
				
				// Remove task
				var removeElement = function (params) {
					$("#task-" + params.id).remove();
				};
				
				// Add Task Button: Stores user input in local storage and calls generateElement
				// ADD TO DB!!!
				var readadd = function() {
					var inputs = $("#read-form :input"),
						id, title, author, image;
				
					title = inputs[0].value;
					author = inputs[1].value;
					image = inputs[2].value;
				
					// check if the user input a title
					if (!title) {
						return;
					}
					
					if (!author) {
						return;
					}
				
					// get a unique id
					id = new Date().getTime();
				
					// store new task into data variable
					data[id] = {
						id : id,
						title: title,
						author: author,
						image: image
					}
				
					// Saving element in local storage
					localStorage.setItem("readData", JSON.stringify(data));
				
					// Generate Todo Element
					generateElement(id,title,author,image);
					
					// Reset Form
					inputs[0].value = "";
					inputs[1].value = "";
					inputs[2].value = "";
					inputs[3].value = "";
				};
				
				// DELETE FROM DB!!!!
				var readclear = function () { 
					// clear data
					data = {};
					
					// clear browser data
					localStorage.setItem("readData", JSON.stringify(data));
					$(".read-task").remove();
				};
				
				window.onload = function() {
					setStatus = document.getElementById('checked');
   				 	setStatus.onclick = function() {
       			 		if(document.getElementById('checked').checked) {
            				localStorage.setItem('checked', "true");
        				} 
        				else {
            				localStorage.setItem('checked', "false");
        				}
    				}

				getStstus = localStorage.getItem('checked');
    				if (getStstus == "true") {
       			 		document.getElementById("checked").setAttribute('checked');
    					} 
    					else {
   			    		}
   			    }
            </script>
            


			<script type="text/javascript">
			
			var commentDatabase = function(bookid) {
				var inputs = $("#comment-form-" +bookid+ " :input"),
					bookid, comment;
				bookid = bookid;
				comment = inputs[0].value;
				
				$.ajax({
					type: "POST",
					url: "comment.php",
					data: { bookid:bookid, comment:comment }
				})
  				.done(function(  ) {
  					comment(bookid);
  					});
				};
			
			//<script type="text/javascript">
				$(document).ready(function(){
                	$("#clear").on("click", function() {
                		$.ajax({
							url: "delete.php",
						})
  						.done(function() {
  							readclear();
    						alert( "Data Deleted! " );
  						});
  					});
                });
    			
    			
    			// Delete Button Function
				$(document).ready(function(){
                	$("#clearBook").on("click", function() {
                		$.ajax({
							url: "delete.php",
						})
  						.done(function() {
  							readclear();
    						alert( "Data Deleted! " );
  						});
  					});
                });                
            	
                
                $(".read-task").draggable();
                readinit();
                
                $(document).ready(function(){
                	$("#add").on("click", function() {
                		var inputs = $("#read-form :input"),
                		id, title, author, image;
						title = inputs[0].value;
						author = inputs[1].value;
						image = inputs[2].value;
						
                		$.ajax({
							type: "POST",
							url: "add.php",
							data: { title: title, author: author, image: image }
						})
						// add tasks to screen by calling readadd( );
  						.done(function(  ) {
  							readadd();
    						alert( "Data Saved: " );
  						});
  					});
                });

                $(document).ready(function(){
                	$("#clear").on("click", function() {
                		$.ajax({
							url: "delete.php",
						})
  						.done(function() {
  							readclear();
    						//alert( "Data Deleted! " );
  						});
  					});
                });
            </script>

        </div>
    </body>
</html>
