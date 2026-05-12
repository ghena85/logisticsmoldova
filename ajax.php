<?php
include "../include/mysql.php";
include "../include/function.php";

session_start();
	if (!$_SESSION['ADMIN_loged']){
		header('Location: login.php');
		exit();
	}

db_open();
  // daca adaugi utilizator 

	$query  ="SELECT * FROM `users` WHERE `email`='".mysql_secure($_POST['email'])."' ";
	$result = mysql_query($query);
	$row = mysql_fetch_array($result);

 if($row['email']!=$_POST['email'])	
 {
   		$code_length = 5;
		$code = "";
		$i = 0;
		while($i <= $code_length )
			{
			$code .= chr(rand(65,90));
			$i++;
			}
			
		 mysql_query("INSERT INTO `users` (`firstname` ,
`email` ,`pwd` 
)
VALUES ('".mysql_secure($_POST['firstname'])."','".mysql_secure($_POST['email'])."','".$code."');");


 }
 
$users = get_rows('users');
?>
                	<select name="id_users" style='float:left' >                    
                    <? 
					foreach($users as $item)
					{
						echo "<option value='$item[id]' ";						
                        echo ">$item[firstname] - $item[email]</option>"; 
					}
					?>
                     </select>
