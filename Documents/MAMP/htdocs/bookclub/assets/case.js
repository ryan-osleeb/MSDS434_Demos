/*
	THE JAVASCRIPT
 */

// We need two things: 1) a variable in which to store the information we obtain from local storage. 
// Let's call this data and let's store the info as JSON. 2) a key or a label for the information in local storage. 
// Let's call this 
// todoData. So when we use getItem and setItem, we need to use the key "todoData".
var data = JSON.parse(localStorage.getItem("caseData"));
data = data || {};

// Now let's make a function to initialize stuff on the screen when the user loads the page.
// This will be called in index.html 
var caseinit = function () {

	// The jquery function $.each() takes two arguments: 1) an object/array/list that it will iterate 
	// over and 2) a function that will be applied to each item. The function takes as arguments the 
	// index of each item in 'data' and the actual information. Remember that the variable 
	// 'data' that we created contains all the tasks that are stored in local storage so we want to 
	// iterate over each task and display it onto the screen: 
	$.each(data, function (index, params) {
		// We should call a function that will write the html onto the screen. 
		// We need to pass the function all the of the information for each item
		// We'll write this function later!  
		createBook(params);
	});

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
			localStorage.setItem("caseData", JSON.stringify(data));

			// Hiding Delete Area
			$("#delete-div").hide();
		}
	})

};

// This function creates the html that will add the tasks to the screen that are in local storage

				var createBook = function(id,title,author,image){
				
					var wrapper;
				
					wrapper = $("<div />", {
						"class" : "case-task",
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
						"value" : "favorite"
					}).appendTo(wrapper);
				
					$("<div />", {
						"class" : "header",
						"text": title
					}).appendTo(wrapper);
				
					/*$("<div />", {
						"class" : "case-image",
						"text": params.image
					}).appendTo(wrapper);*/
				
					$("<div />", {
						"class" : "case-author",
						"text": author
					}).appendTo(wrapper);
					
					$("<img />", {
						"class" : "case-image",
						"src" : image
					}).appendTo(wrapper);
					
					$("<form>", {
						"action" : "comment.php",
						"method" : "post"
					}).appendTo(wrapper);

					$("<input />", {
						"type" : "text",
						"id" : "comment",
						"placeholder" : "Comment"
					}).appendTo(wrapper);
	
					$("</form>").appendTo(wrapper);

					$("<input />", {
						"type" : "button",
						"class" : "btn btn-primary",
						"value" : "Comment",
						"onclick" : "case.comment();"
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

// Add Task Button: Stores user input in local storage and calls createBook
var caseadd = function() {
	var inputs = $("#case-form :input"),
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
	localStorage.setItem("caseData", JSON.stringify(data));

	// Generate Todo Element
	createBook(data[id]);
	
	// Reset Form
	inputs[0].value = "";
	inputs[1].value = "";
	inputs[2].value = "";
};

//local storage of checked box
window.onload = function() {
				setStatus = document.getElementById('checked');
   				 setStatus.onclick = function() {
       			 if(document.getElementById('checked').checked) {
            		localStorage.setItem('checked', "true");
        		} else {
            		localStorage.setItem('checked', "false");
        		}
    		}

				getStstus = localStorage.getItem('checked');
    			if (getStstus == "true") {
       			 console.log("its checked");
       			 document.getElementById("checked").setAttribute('checked');
    			} else {
        			console.log("its not checked");
   			    }
   			    }

// Comment Button: Stores user input in local storage and calls createBook
				// ADD TO DB!!!
				var casecomment = function(params) {
					var inputs = $("#case-form :input"),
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
					localStorage.setItem("caseData", JSON.stringify(data));
				
					// Generate Todo Element
					createBook(id,comment);
					
					// Reset Form
					inputs[0].value = "";
				};

var caseclear = function () { 
	// clear data
	data = {};
	
	// clear browser data
	localStorage.setItem("caseData", JSON.stringify(data));
	$(".case-task").remove();
};



