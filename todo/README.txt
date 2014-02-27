1) Open MAMP, put all files in MAMP htdocs folder
2) Create your database in phpmyadmin
2) Change index.html to index.php
3) Create a php file to connect to your database. Your host is 'localhost' and default password and username 
is most likely 'root'. 
4) Check that you are connecting (localhost url)
5) Let's create a table for our todo list. For simplicity, we're going to ignore the date and just store
   the title/description.
6) There's three database operations we'll need to do here: 
   1) INSERT when the user adds a task
   2) Empty the table when the user clicks 'clear all'
   3) When the page loads, we want to query the database for the task list (not local storage as before)
   Let's write those files now. Remember to require the necessary files at the top of other files when you use them!
7) Now let's look at index.php. We're going to move our javascript into this file so that it'll be easier to have our 
PHP and javascript functions interact
8) Remove onClick functions. We want these to be called after we insert into our database. 
9) First thing to remember about jquery is that if we want anything to respond to an event, such as
when the user clicks on stuff, the code needs to be inside a $(document).ready( function() {...});
10) Now lets do some jquery magic: $("#add").on('click', function() {...
11) 
