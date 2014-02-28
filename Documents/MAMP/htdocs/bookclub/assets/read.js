// Javascript Code

var todo = todo || {};

// Create local storage for Entering New books
var data = JSON.parse(localStorage.getItem("todoData"));
data = data || {};

// Create local storage for entering comments
var checkData = JSON.parse(localStorage.getItem("checkData"));
checkData = checkData || {};

/*
// Initialize page
todo.init = function (options) {
	$.each(data, function (index, params) {
		generateElement(params);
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

			// Updating local storage
			delete data[id];
			localStorage.setItem("todoData", JSON.stringify(data));

			// Hiding Delete Area
			$("#delete-div").hide();
		}
	})

};
*/

/*
// Add Book
var generateElement = function(params){
	var wrapper;

	wrapper = $("<div />", {
		"class" : "todo-task",
		"id" : "task-" + params.id,
		"data" : params.id
	}).appendTo("#pending");

	$("<div />", {
		"class" : "header",
		"text": "Favorite?"
	}).appendTo(wrapper);

	$("<input/>", {
		"type" : "checkbox",
		"name" : "favorite",
		// Can add part
		"value" : "favorite"
	}).appendTo(wrapper);
	
	//text = "Favorite";
	//text.appendTo(wrapper);
	//$("Favorite").appendTo(wrapper);
	
	$("<div />", {
		"class" : "header",
		"text": "Title: " + params.title
	}).appendTo(wrapper);

	$("<div />", {
		"class" : "todo-date",
		"text": "Author: " + params.author
	}).appendTo(wrapper);

	$("<div />", {
		"class" : "todo-description",
		"text": "Ben's Comments: " + params.comments
	}).appendTo(wrapper);
	
	$("<img />", {
		"class" : "todo-url",
		"src": params.url,
		"alt": "book cover"
	}).appendTo(wrapper);
	
	// Creating form that can be accessed via comment-form
	$("<form id=\"comment-form-\"" + params.title + ">", {
		"action" : "addcomment.php",
		// or is this get??????
		"method" : "post"
	}).appendTo(wrapper);
	
	$("<input />", {
		"type" : "text",
		"id" : "comment-" + params.title,
		"placeholder" : "Add Comment"
	}).appendTo(wrapper);

	$("</form>").appendTo(wrapper);

	$("<input />", {
		"type" : "button",
		"class" : "btn btn-primary",
		"value" : "Comment",
		"onclick" : "todo.addcomment(" + params.title + ");"
	}).appendTo(wrapper);
	
	$("<div />", {
		"id" : "comment-section-" + params.title,
		"class" : "comment-section",
		"text": "Comment Section:"
	}).appendTo(wrapper);

	$("<input />", {
		"type" : "button",
		"class" : "btn btn-primary",
		"value" : "Hide/Show",
		"onclick" : "$('#comment-section-" + params.title + "').toggle();"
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

*/
/*
// Add Book Comment
var generateCommentElement = function(params){
	var wrapper;
	
	// HOW TO PUT THIS COMMENT INTO THE div called comment-section-params.booktitle
	
	wrapper = $("<div />", {
		"class" : "todo-task",
		"id" : "task-" + params.id,
		"data" : params.id
	}).appendTo("#pending");

	$("<div />", {
		"class" : "header",
		"text": params.comment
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
*/
/*
// Add Task Button: Stores user input in local storage and calls generateElement
todo.add = function() {
	var inputs = $("#todo-form :input"),
		id, title, author, comments, url, tempData;

	title = inputs[0].value;
	author = inputs[1].value;
	comments = inputs[2].value;
	url = inputs[3].value;

	if (!title) {
		return;
	}

	if (!author) {
		return;
	}

	id = new Date().getTime();

	data[id] = {
		id : id,
		title : title,
		author : author,
		comments: comments,
		url : url
	}

	// Saving element in local storage
	localStorage.setItem("todoData", JSON.stringify(data));

	// Generate Todo Element
	generateElement(data[id]);

	// Reset Form
	inputs[0].value = "";
	inputs[1].value = "";
	inputs[2].value = "";
	inputs[3].value = "";
};

todo.clear = function () {
	data = {};
	localStorage.setItem("todoData", JSON.stringify(data));
	$(".todo-task").remove();
};
*/

/*
// Add Comment Button: Stores user input in local storage and calls generateElement
todo.addcomment = function(params) {
	var inputs = $("#comment-form-"+ params +" :input"),
		id, comment;

	comment = inputs[0].value;
	booktitle = params;

	if (!comment) {
		return;
	}

	id = new Date().getTime();

	commentData[id] = {
		id : id,
		comment : comment
		booktitle = booktitle
	}

	// Saving element in local storage
	localStorage.setItem("commentData", JSON.stringify(data));

	// Generate Todo Element
	generatecommentElement(data[id]);

	// Reset Form
	inputs[0].value = "";
	inputs[1].value = "";
};
*/


