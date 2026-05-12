<?

$table="users";
$page_list="index.php?module=users_list";
$page_item="index.php?module=users_item";

if (isset($_POST['submit_x']))
{
	if ($_POST['id']<>"")
	{
	
	$query  ="SELECT * FROM `users` WHERE `email`='".mysql_secure($_POST['email'])."' ";
	$result = mysql_query($query);
	$row = mysql_fetch_array($result);

 if($row['email']!=$_POST['email'])	
 {
		mysql_query("update `$table` set
		`email`='".mysql_secure($_POST['email'])."',
		`firstname`='".mysql_secure($_POST['firstname'])."' where `id`='{$_POST['id']}'");
	}
 }	
	else
	{
	 
	$query  ="SELECT * FROM `users` WHERE `email`='".mysql_secure($_POST['email'])."' ";
	$result = mysql_query($query);
	$row = mysql_fetch_array($result);

 if($row['email']!=$_POST['email'])	
 {	
 //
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
}	
	
	echo mysql_error();
	header("Location:".$page_list);
	exit();
}

$id = ceil($_GET['id']);
if ($id>0)
{
	$edit_item = get_item($table,$id);
}
else
{
	$edit_item = array();
}
//echo "<pre>";print_r($edit_item);echo"</pre>";

?>

