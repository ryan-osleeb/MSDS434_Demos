/*
	THE JAVASCRIPT
 */

// We need two things: 1) a variable in which to store the information we obtain from local storage. 
// Let's call this data and let's store the info as JSON. 2) a key or a label for the information in local storage. 
// Let's call this 
// todoData. So when we use getItem and setItem, we need to use the key "todoData".
var data = JSON.parse(localStorage.getItem("todoData"));
data = data || {};

// Now let's make a function to initialize stuff on the screen when the user loads the page.
// This will be called in index.html 
var todoinit = function () {

	// The jquery function $.each() takes two arguments: 1) an object/array/list that it will iterate 
	// over and 2) a function that will be applied to each item. The function takes as arguments the 
	// index of each item in 'data' and the actual information. Remember that the variable 
	// 'data' that we created contains all the tasks that are stored in local storage so we want to 
	// iterate over each task and display it onto the screen: 
	$.each(data, function (index, params) {
		// We should call a function that will write the html onto the screen. 
		// We need to pass the function all the of the information for each item
		// We'll write this function later!  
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

			// Update local storage
			delete data[id];
			localStorage.setItem("todoData", JSON.stringify(data));

			// Hiding Delete Area
			$("#delete-div").hide();
		}
	})

};

// This function creates the html that will add the tasks to the screen that are in local storage

// 
var generateElement = function(params){

	var wrapper;

	wrapper = $("<div />", {
		"class" : "todo-task",
		"id" : "task-" + params.id,
		"data" : params.id
	}).appendTo("#pending");

	$("<div />", {
		"class" : "header",
		"text": params.title
	}).appendTo(wrapper);

	$("<div />", {
		"class" : "todo-date",
		"text": params.date
	}).appendTo(wrapper);

	$("<div />", {
		"class" : "todo-description",
		"text": params.description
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
var todoadd = function() {
	var inputs = $("#todo-form :input"),
		id, title, description, date;

	title = inputs[0].value;
	description = inputs[1].value;
	date = inputs[2].value;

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
		date: date,
		description: description
	}

	// Saving element in local storage
	localStorage.setItem("todoData", JSON.stringify(data));

	// Generate Todo Element
	generateElement(data[id]);
	
	// Reset Form
	inputs[0].value = "";
	inputs[1].value = "";
	inputs[2].value = "";
};

var todoclear = function () { 
	// clear data
	data = {};
	
	// clear browser data
	localStorage.setItem("todoData", JSON.stringify(data));
	$(".todo-task").remove();
};



