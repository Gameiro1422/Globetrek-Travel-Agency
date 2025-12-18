<?php

	//check for authentication information and potential navigation menu
	$path = 'goodies/header.php';		
	if (  file_exists($path) ){
	   require_once($path);				
	}
	else{
	   echo 'Internal server error: please try again later (Code: 8).';
	   die();		
	}
	
	if ( !empty($_POST) ){ #Code execution only enters the if after a first form submission (with or without data in the form fields).
		
		/* Let's include the validation function - BagOfTtricks.php - 
		 * so that it can be used in this process.	
	   */
	   # this file is in a folder - "goodies". Therefore, it needs to be included in the path.
	   $path = 'goodies/BagOfTricks.php';		
		if (  file_exists($path) ){
		   require_once($path);				
		}
		else{
		   echo 'Internal server error: please try again later (Code: 8).';
		   die();		
		}
		 	
		/* Form' fields validation is dealt with by a function designed for each different form and implemented in the BagOfTricks.php file.
		 * That function will return an array if any field has content that is not compliant with the established rules or a true value if 
		 * no errors are detected.
		 * It accepts, as a parameter, all the data that the user submitted via form, which is nicely packaged in $_POST and in $_FILE (image file).
	   */
	
	  	$myFile = $_FILES; # the array is going to be altered.
		$validationResult = validateproductform ($_POST, $_FILES);
		
		//check if there were errors in filling out the form by checking the value in the $validationResult variable. 
		if ( ! is_array($validationResult) && ! is_string($validationResult) ){
			/* no errors were present in the form. Proceed to insert the new user in the "users" table from "aulas" database. The latter
			 * can be accessed via browser, using http://localhost/adminer. Table "users" will be created in class. All the database
			 * related processes are implemented in the DatabaseManager.php file. As such, it must be included.
		    */ 	
			
			$path = 'goodies/DatabaseManager.php';		
		   if (  file_exists($path) ){
				 require_once($path);				
		   }
		   else{
			   echo 'Internal server error: please try again later (Code: 11).';
			   die();		
		   }
		 
			// establish a connection to the database by calling the proper function that exists in the DatabaseManager.php file			
			$myDb = establishDbConnection();		
         
			//check if a fatal error occourred          
         if ( is_string( $myDb) ){
				// unable to connect to the database, which constitutes a fatal error.         
         	echo "The web application is unable to function properly at this time. Please try again later.";
         	die();
         }
         else {
         	
         	//first things first: let's check if there is already a username or an email like the ones the user is trying to register.
				
				//declare a simple error structure to better inform the user about what the change needs to be in the register data
				$alreadyInUse = array( 'nome' => false);         	
         	
         	//now, the query
         	$query = "SELECT * FROM produtos WHERE nome=?";
         	$type = array('s');
		$arguments = array($_POST['nome']);
			
         	$result = executeQuery( $myDb, $query, $type, $arguments);

         	//check if an error has occurred (result is a string)
         	if (!empty ($result) && is_string($result) ){
					echo $result;	
         	}
         	elseif( !empty($result) && !$result ){
         		echo "This operation is unavailable right now. Please try again later (Code: 20)";
         		die();
         	}
         	else{
					
					//query successful. Are there results?					         		
					if ( mysqli_num_rows($result) > 0 ){
						
						//no one know how many lines are returned. We can have a maximum of two lines, assuming that both the email and the username are in different registered users records.
						while ($row = mysqli_fetch_assoc($result) ){
						
							//is the email or the username that are the same in this record?
							if ( $_POST['nome'] == $row['nome']){
								$alreadyInUse['nome'] = true;
							}						
						}						
					}         		
         		else{
						//now the new user can be registered					
					
						/* However, before doing so, the valid image should be moved to the final folder from the temporary folder
						 * Please do be aware that any image should be saved outside the web root folder. Furthermore, the file 
						 * should be read by a PHP function and written in the file to be stored to have increased security.
						 * However, given that this is an introductory UC, these measures will not be implemented. 
					   */ 
					   $imageNameBits = explode (".", $myFile['image']['name']); # get both the original name and the extension in an array.
						$newFileName = time() . "_" . md5($imageNameBits[0]) . "." . $imageNameBits[1]; # define a unique name for the file and to be stored in the database's table.

						if ( ! move_uploaded_file($myFile['image']['tmp_name'], $imageFolder . "/" . $newFileName )) {
   						 echo "Fatal error. The web application is not working properly. Please try again later.";
   						 die();
						}
				
						// prepare and execute the MySQl statement to insert data for a new user in the 'users' table.
						$query = 'INSERT INTO produtos (nome, preco, quantidade, companhia, image) VALUES (?, ?, ?, ?, ?)';
						$type = array('s', 'd', 'i', 's', 's'); 
						$arguments = array($_POST['nome'], $_POST['preco'], $_POST['quantidade'], $_POST['companhia'], $newFileName);
         			$result = executeQuery( $myDb, $query, $type, $arguments);
         	       		
         			//check if an error has occurred (result is a string)
         			if (!empty ($result) && is_string($result) ){
							echo $result;	
         			}
         			elseif( !empty($result) && !$result ){
         				echo "This operation is unavailable right now. Please try again later (Code: 20)";
         				die();
         			}
         			else{
         				/* Going to send a message via session. This does not mean that the user is authenticated: only that the session is being used as a covert communication channel.
         				 * Please see the codes.php file to have the meaning of each message. 
         				 */
         				
         				//check if a session is already started to avoid warnings.
							if (session_status() === PHP_SESSION_NONE) {
    							session_start();
   						}
   						
   						//place the success code in the session
         				$_SESSION['code'] = 100;
         				
         				//the user is registered. Go to the homepage.
							header('Location:PgInicial.php');
							die();       	
         			}
         	
         			// close the active database connection
         			$result = endDbConnection( $myDb );
						die();           	
         		}	  
			}      
		}
		// if the code execution reaches this line, it means that there is at least one error in the form. It will be printed near the respective form field.	
	}
} //end main if
?>
<form action="" method="POST" enctype="multipart/form-data">
    <h2>Registar Produto</h2>
  <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Viagens Incríveis</title>
  <link rel="stylesheet" href="registarproduto.css">
</head>
    <!-- Nome -->
    <label for="nome">Nome:</label><br>
    <input type="text" id="nome" name="nome" value="<?php
        if (!empty($validationResult) && isset($validationResult['nome']) && !$validationResult['nome'][0]) {
            echo htmlspecialchars($_POST['nome']);
        }
    ?>"><br>
    <?php
        if (!empty($validationResult) && isset($validationResult['nome']) && $validationResult['nome'][0]) {
            echo '<span style="color:red;">' . $validationResult['nome'][1] . '</span><br>';
        }
    ?>

		    <!-- Companhia -->
    <label for="companhia">Companhia:</label><br>
    <input type="text" id="companhia" name="companhia" value="<?php
        if (!empty($validationResult) && isset($validationResult['companhia']) && !$validationResult['companhia'][0]) {
            echo htmlspecialchars($_POST['companhia']);
        }
    ?>"><br>
    <?php
        if (!empty($validationResult) && isset($validationResult['companhia']) && $validationResult['companhia'][0]) {
            echo '<span style="color:red;">' . $validationResult['companhia'][1] . '</span><br>';
        }
    ?>

    <!-- Quantidade -->
    <label for="quantidade">Quantidade:</label><br>
    <input type="number" id="quantidade" name="quantidade" step="1" min="0" value="<?php
        if (!empty($validationResult) && isset($validationResult['quantidade']) && !$validationResult['quantidade'][0]) {
            echo htmlspecialchars($_POST['quantidade']);
        }
    ?>"><br>
    <?php
        if (!empty($validationResult) && isset($validationResult['quantidade']) && $validationResult['quantidade'][0]) {
            echo '<span style="color:red;">' . $validationResult['quantidade'][1] . '</span><br>';
        }
    ?>
  <!-- Preço -->
    <label for="preco">Preço:</label><br>
    <input type="text" id="preco" name="preco" value="<?php
        if (!empty($validationResult) && isset($validationResult['preco']) && !$validationResult['preco'][0]) {
            echo htmlspecialchars($_POST['preco']);
        }
    ?>"><br>
    <?php
        if (!empty($validationResult) && isset($validationResult['preco']) && $validationResult['preco'][0]) {
            echo '<span style="color:red;">' . $validationResult['preco'][1] . '</span><br>';
        }
    ?>9
    <!-- Imagem -->
    <label for="image">Imagem:</label><br>
    <input type="file" id="image" name="image"><br>
    <?php
        if (!empty($validationResult) && isset($validationResult['image']) && $validationResult['image'][0]) {
            echo '<span style="color:red;">' . $validationResult['image'][1] . '</span><br>';
        }
    ?>

    <!-- Botão de Submissão -->
    <br>
    <input type="submit" value="Registrar Produto">
</form>

</body>
</html>