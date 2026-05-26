
 <?php
 $host = 'localhost';
 $username = 'root';
 $password = 'root';
 $dbname = 'lms';


  $conn = mysqli_connect ($host, $username, $password, $dbname);
  //mysqli_connect It opens a connection to a MySQLi Server
   
          if(mysqli_connect_errno()) { 
             die('Could not connect: ' . mysqli_connect_error($conn));
    } 
	echo '';
	//select the data base
	$db= mysqli_select_db($conn,'lms');
	
	if(!$db){

	echo '';
	
	}else {
	  echo ''; 
	}
	
	
	
	  //mysqli_close($conn); ?> 
      </body> 
	  </html>
      