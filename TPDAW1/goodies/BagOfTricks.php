<?php
/* This file contains all the validation functions that are developed in this class. Moreover, each different form
 * in the web application under development will have it's own validation function, responsible for calling each
 * individual validation for the different form fields submitted.
 * As each validation function may depend on available web application parameters - described in the ConfigApp.php file - 
 * there is the need to include them in the code, whenever it will be needed. Please pay attention that each function
 * is contained, which means that if the ConfigApp.php file (or any other by the way) is needed in different functions
 * it has to be included every time.
 */
	
function validateUpdateForm($data){
		
	# relative path to the web root folder. 
	$path = 'goodies/ConfigApp.php';	
	if (  file_exists($path) ){
		require($path);				
   }
	else{
	   return 'Internal server error: please try again later (Code: 9).';
	   die();		
	}	
	
	/* Declare an error array to keep track of possible errors in the submitted form' fields. This structure
	 * will enable to return to the function caller the list of possible errors so that it can show the user
	 * whenever and wherever it is deemed more effective. For this reason, each form' field must be in this array.
	 */
	$errors = array( 'email' => array(false, "Invalid email format"),
	                 'password' => array(false, "The password must have between $minPassword and $maxPassword alfanumeric or special chars."),
	                 'rpassword' => array(false, "Passwords do not match.")
            	   );
   
	//check if the data array sent has all the needed fields
	if ( count(array_diff(array_keys($errors), array_keys($data))) != 0){
		//the arrays are not the same. Something is wrong and both the required fields, errors array and from data sent may need to be corrected 		
		return ('Form data mismatches. Please correct it.');
	}
   			   			
	//begin to validate fields assuming that they are all required. Furthermore declare an error flag to simplify in the end.
	$flag = false; # no form field has errors presently
	if ( ! validateEmail($data['email']) ){
		//the email field is invalid.
		$errors['email'][0] = true;
		$flag = true;
	}			
			
	if ( ! validatePassword($data['password'], $minPassword, $maxPassword ) ){
		//the password field is not correct.
	   $errors['password'][0] = true;
		$flag = true;
	}
	elseif( $data['rpassword'] != $data['password'] ){
		//the rpassword content is not the same as the password, which is an error.
		$errors['rpassword'][0] = true;
		$flag = true;
	}			
						
	//the form was validated. Is there an error? If so, return the errors array. Otherwise, return true.
	if( !$flag ){
		return(true);
	}	
	else{
		return( $errors );			
	}
} 
  
function validateLoginForm($data){
		
			# relative path to the web root folder. 
			$path = 'goodies/ConfigApp.php';	
		   if (  file_exists($path) ){
				 require($path);				
		   }
		   else{
			   return 'Internal server error: please try again later (Code: 9).';
			   die();		
		   }	
	
			/* Declare an error array to keep track of possible errors in the submitted form' fields. This structure
			 * will enable to return to the function caller the list of possible errors so that it can show the user
			 * whenever and wherever it is deemed more effective. For this reason, each form' field must be in this array.
	       */
			$errors = array( 'username' => array(false, "Invalid username: it must have between $minUsername and $maxUsername alfabetic and/or numeric chars. The underscore is also allowed."),
			                 'password' => array(false, "The password must have between $minPassword and $maxPassword alfanumeric or special chars.")
            			   );
   
			//check if the data array sent has all the needed fields
			if ( count(array_diff(array_keys($errors), array_keys($data))) != 0){
				//the arrays are not the same. Something is wrong and both the required fields, errors array and from data sent may need to be corrected 		
				return ('Form data mismatches. Please correct it.');
			}
   			   			
			//begin to validate fields assuming that they are all required. Furthermore declare an error flag to simplify in the end.
			$flag = false; # no form field has errors presently
			if ( ! validateUsername($data['username'], $minUsername, $maxUsername ) ){
				//the username field is not correct.
				$errors['username'][0] = true;
				$flag = true;
			}			
						
			if ( ! validatePassword($data['password'], $minPassword, $maxPassword ) ){
				//the password field is not correct.
				$errors['password'][0] = true;
				$flag = true;
			}
	
			//the form was validated. Is there an error? If so, return the errors array. Otherwise, return true.
			if( !$flag ){
				return(true);
			}	
			else{
				return( $errors );			
			}
	}

	function validateRegisterForm($data, $files){
		
		# relative path to the web root folder. 
			$path = 'goodies/ConfigApp.php';	
		   if (  file_exists($path) ){
				 require($path);				
		   }
		   else{
			   return 'Internal server error: please try again later (Code: 9).';
			   die();		
		   }	

			/* Declare an error array to keep track of possible errors in the submitted form' fields. This structure
			 * will enable to return to the function caller the list of possible errors so that it can show the user
			 * whenever and wherever it is deemed more effective. For this reason, each form' field must be in this array.
	       */
			$errors = array( 'username' => array(false, "Invalid username: it must have between $minUsername and $maxUsername alfabetic and/or numeric chars. The underscore is also allowed."),
			                 'email' => array(false, 'Invalid email format.'),
			                 'password' => array(false, "The password must have between $minPassword and $maxPassword alfanumeric or special chars."),
			                 'rpassword' => array(false, "Passwords do not match.")
            			   );
   
			//check if the data array sent has all the needed fields
			if ( count(array_diff(array_keys($errors), array_keys($data))) != 0){
				//the arrays are not the same. Something is wrong and both the required fields, errors array and from data sent may need to be corrected 		
				return ('Form data mismatches. Please correct it.');
			}
   			   			
			//begin to validate fields assuming that they are all required. Furthermore declare an error flag to simplify in the end.
			$flag = false; # no form field has errors presently
			if ( ! validateUsername($data['username'], $minUsername, $maxUsername ) ){
				
				//the username field is not correct.
				$errors['username'][0] = true;
				$flag = true;
			}			
			
			if ( ! validateEmail($data['email']) ){
				//the email field is invalid.
				$errors['email'][0] = true;
				$flag = true;
			}			
			
			if ( ! validatePassword($data['password'], $minPassword, $maxPassword ) ){
				//the password field is not correct.
				$errors['password'][0] = true;
				$flag = true;
			}
			elseif( $data['rpassword'] != $data['password'] ){
				//the rpassword content is not the same as the password, which is an error.
				$errors['rpassword'][0] = true;
				$flag = true;
			}	
	
			//the form was validated. Is there an error? If so, return the errors array. Otherwise, return true.
			if( !$flag ){
				return(true);
			}	
			else{
				return( $errors );			
			}
	}
     function validateproductform($data, $files){
		
		# relative path to the web root folder. 
			$path = 'goodies/ConfigApp.php';	
		   if (  file_exists($path) ){
				 require($path);				
		   }
		   else{
			   return 'Internal server error: please try again later (Code: 9).';
			   die();		
		   }	

			/* Declare an error array to keep track of possible errors in the submitted form' fields. This structure
			 * will enable to return to the function caller the list of possible errors so that it can show the user
			 * whenever and wherever it is deemed more effective. For this reason, each form' field must be in this array.
	       */
			$errors = array( 'nome' => array(false, "Invalid nome: it must have between $minnome and $maxnome alfabetic and/or numeric chars. The underscore is also allowed."),
			                 'preco' => array(false, 'Invalid preco format.'),
			                 'quantidade' => array(false, 'Invalid quantidade format.'),
			                 'companhia' => array(false, "Invalid companhia format.")
            			   );
   
			//check if the data array sent has all the needed fields
			if ( count(array_diff(array_keys($errors), array_keys($data))) != 0){
				//the arrays are not the same. Something is wrong and both the required fields, errors array and from data sent may need to be corrected 		
				return ('Form data mismatches. Please correct it.');
			}
   			   			
			//begin to validate fields assuming that they are all required. Furthermore declare an error flag to simplify in the end.
			$flag = false; # no form field has errors presently
			if ( ! validateNome($data['nome'], $minnome, $maxnome ) ){
				
				//the username field is not correct.
				$errors['nome'][0] = true;
				$flag = true;
			}			

			if ( ! validatepreco($data['preco']) ){
				//the email field is invalid.
				$errors['preco'][0] = true;
				$flag = true;
			}				
			if ( ! validatepreco($data['quantidade']) ){
				//the email field is invalid.
				$errors['quantidade'][0] = true;
				$flag = true;
			}	
			if ( ! validatecompanhia($data['companhia'],$min, $max ) ){
				$errors['companhia'][0] = true;
				$flag = true;
			}	
	if ( is_string ($result = validateproductformImage($tempImage = array_pop($_FILES), $fileSize, $allowedTypes)) ){
				//the image field is invalid. Let us add an error field to the errors array with the proper message to be displayed to the user.					
				$errors['userImage'] = array(true, $result);
				$flag = true;

				// if the image form field is not empty, the temporary file uploaded to the server should be erased
				if ( !empty ($tempImage['tmp_name']) ){
					unlink( $tempImage['tmp_name']); # erase the invalid image from the temporary folder.
				}
			}
	
			//the form was validated. Is there an error? If so, return the errors array. Otherwise, return true.
			if( !$flag ){
				return(true);
			}	
			else{
				return( $errors );			
			}
	}

	/* ----------------------------------------------------------------------------------- */
	// This function validates an email regarding it's structure.
	function validateEmail($email){
		return( filter_var($email, FILTER_VALIDATE_EMAIL) ); # it will return false if the email is invalid and true if valid.		
	}

   // This function validates an username regarding it's structure and content.
	function validateUsername($username, $min, $max){
		$expression = '/^(?=[\W]+[a-zA-Z0-9]|[a-zA-Z0-9]+[\W]|[a-zA-Z0-9]+).{'. $min . ',' . $max .'}$/';
		/* This expression in adapted from the web: it allows special and alphanumeric chars but only 
		 * in the presence of one another. Please note that \W means any word char (including special chars)
		 */ 
		return( preg_match($expression, $username) );		
	}

	// This function validates a password regarding both structure and content
	function validatePassword($password, $min, $max){
		$expression = '/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{' . $min . ',' . $max . '}$/';
		/* This expression was obtained in https://uibakery.io/regex-library/password-regex-php
		 * Please read the source to obtain a more detailed explanation but in short the password must have
		 * an upper case, lower case, numeric and special char to be valid, between a minimum and a maximum.
		 */
		 return( preg_match($expression, $password) );	
		
	}
	function validateproductformImage($image, $size, $type){
	
		// the function receives a $_FILES array for the image to validate. This way it can work with any type of form.
		
		//first, check if there was an error uploading the file to the temporary folder
		if ( $image['error'] !== UPLOAD_ERR_OK){
    		return ("Error uploading file. Please try again.");
    		die();
		}
		elseif( $image['size'] > $size ) { # now let us check the size
			return ("The file size cannot exceed 5MB"); # Please note that the size can be imputed automatically in the error message. For that, a conversion must be made. It seams out of scope for the UC.
    		die();
		}
		elseif( !in_array(mime_content_type($image['tmp_name']), $type)) { # now, filetype will be checked. 
			return ("The file type is not allowed. Only JPG and PNG files please."); # again, this can be further optimised to be more generic.
    		die();
		}
		else{
			# the file is valid.
			return(false);
		}
	}
	function validateNome($nome, $min, $max){
		$expression = '/^[A-z0-9_\s\/ç\-\é]{'. $min . ',' . $max .'}$/';
		/* This expression in adapted from the web: it allows special and alfanumeric chars but only 
		 * in the presence of one another. Please note that \W means any word char (including special chars)
		 */ 
		return( preg_match($expression, $nome) );		
	}
	function validateQuantidade($quantidade) {
		/* This expression in adapted from the web: it allows special and alfanumeric chars but only 	
		 * in the presence of one another. Please note that \W means any word char (including special chars)
		 */ 
		if (filter_var($quantidade, FILTER_VALIDATE_INT) && $quantidade > 0) {
			return true;
		} 
		else {
			return false;
		}
    }
	function validatePreco($preco){ 
		/* This expression in adapted from the web: it allows special and alfanumeric chars but only 
		 * in the presence of one another. Please note that \W means any word char (including special chars)
		 */ 
		 if ( filter_var($preco,FILTER_VALIDATE_FLOAT) && $preco > 0){
			 return(true);
		 }
		 else{
			return(false);
		 }
	}
	function validatecompanhia($companhia, $min, $max){
		$expression = '/^[A-z0-9_\s\/ç\-\é]{'. $min . ',' . $max .'}$/';
		/* This expression in adapted from the web: it allows special and alfanumeric chars but only 
		 * in the presence of one another. Please note that \W means any word char (including special chars)
		 */ 
		return( preg_match($expression, $companhia) );		
	}
?>
