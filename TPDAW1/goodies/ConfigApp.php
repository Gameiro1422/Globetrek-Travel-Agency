<?php
	//this is the App configuration file, where all relevant parameters are defined.
	
	//validation parameters
	$minUsername = 4;
	$maxUsername = 32;
	$minnome = 4;
	$maxnome = 32;
	$min = 2;
	$max = 60;
	$minPassword = 6;
	$maxPassword = 48;
	$fileSize = 20 * 1024 * 1024;; #five MB allowed per file upload
	$imageFolder = "images";
	
	//database parameters
	$dbHost = "localhost";
	$dbUsername = "karen";
	$dbPassword = "cm";
	$dbName = "trabalho";
	
	//pages that can be viewed without authentication - add more if needed.
	$pages = array('PgInicial',
						'registerForm',
						'loginForm',
	              );
	
	//pages that can be viewed by the admin user only.
	$adminPages = array('admin'
	              );
	              
   // allowed file types for the user's image when registering in the web application
   // Define allowed mime types
	$allowedTypes = array('image/jpeg',
								 'image/jpg',    						    
    						    'image/png',
						 ); 
?>
