<?

$table=$db_prefix."_history";
$page_list="index.php?module=history_list&house_id=".$_GET['house_id'];
$page_item="index.php?module=history_item&house_id=".$_GET['house_id'];

$zile = floor(($_POST['check_out']-$_POST['check_in']));
//echo "zile".$zile;
$apartment = get_item('houses',$_GET['house_id']);
//echo "==bonus".$apartment['bonus'];
$bonus = $zile*$apartment['bonus'];
/* house detail */  
$query1  ="SELECT * FROM `tbl_history` WHERE `id`='".$_GET['id']."' ";
	$result1 = mysql_query($query1);
	$row1 = mysql_fetch_array($result1);
	
if ($_GET['action']=="delete")
	{
		delete_item('bonus_info',$_GET['bid']);
	}
  //echo "typoe o f = ".$row1['type_of_rent'];        
 
if($_POST['add_bonus'] and ($row1['type_of_rent']==0))
{
  
  if($_POST['text'] and $_POST['bonus'])
  {
    mysql_query("insert into `bonus_info`(`id_tbl_history`,`house_id`,`text`,`bonus`,`id_users`) values('".$_GET['id']."','".$_GET['house_id']."','".$_POST['text']."','".$_POST['bonus']."','".$_POST['id_users']."')");
  }	
}
// daca adaugi utilizator 
elseif($_POST['add_users']==1)
{
	$query  ="SELECT * FROM `users` WHERE `email`='".mysql_secure($_POST['email'])."' ";
	$result = mysql_query($query);
	$row = mysql_fetch_array($result);

 if($row['email']!=$_POST['email'])	
 {
    mysql_query("INSERT INTO `users` (`firstname` ,
    `email` 
    )
   VALUES ('".mysql_secure($_POST['firstname'])."','".mysql_secure($_POST['email'])."');");
 }

 
}
else
{
 if (isset($_POST['submit_x']))
 {
	if ($_POST['id']<>"")
	{
		$id = ceil($_POST['id']);
	}
	else
	{	    
	    mysql_query("insert into `$table`(`house_id`) values('".$_GET['house_id']."')");
	    $id = mysql_insert_id();
		$id_db = mysql_insert_id();
		
		// daca este zilnik
		if($bonus>0 and $_POST['type_of_rent']==0)
		{
		 $_POST["send_bonus"] = 1;
		 $_POST["send_login"] = 1;
		} 
		

	}
	//daca nu este zilnik bonus este zero
	if($_POST['type_of_rent']==1) $bonus = 0;
	
	 $q = ("update `$table` set
	`check_in`='".strtotime($_POST['check_in'])."',
	`check_in_time`='".$_POST['check_in_time']."',
	`check_out`='".strtotime($_POST['check_out'])."',
	`check_out_time`='".$_POST['check_out_time']."',	
	`type_of_rent`='".$_POST['type_of_rent']."',
	`price_per_unit`='".$_POST['price_per_unit']."',
	`total_amount`='".$_POST['total_amount']."',
	`agents_commission`='".$_POST['agents_commission']."',
	`add_agent`='".$_POST['add_agent']."',
	`net_profit`='".$_POST['net_profit']."',
	`taxa_type`='".$_POST['taxa_type']."',
	`taxa_value`='".$_POST['taxa_value']."',
	`comments`='".mysql_escape_string($_POST['comments'])."',
	`angajat`='".$_POST['angajat']."',
	`status`='".$_POST['status']."' ,
	`continue`='".$_POST['transfer']."',
	`bonus`='".$bonus."',
	`id_users`='".$_POST['id_users']."'
	where `id`='".$id."'");
	//echo $q;
	mysql_query($q);	
		//echo mysql_error();
	header("Location:".$page_list);
	
 }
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
$users =  get_rows('users','','firstname','asc');
if(isset($_GET['house_id'])){$hd=$_GET['house_id'];}else{$hd=0;}
$house = get_item("houses",$hd);

//cauta istoria
$bonus_list = get_list("*",'bonus_info'," `id_tbl_history` ='".$_GET['id']."' ","id","desc");

$bonus_use = get_list("*",'bonus_info'," `id_users` ='".($edit_item['id_users'])."' ","id","desc");

$total_bonus = get_list("*",'tbl_history'," `id_users` ='".($edit_item['id_users'])."' ","id","desc");

//echo "<pre>";print_r($edit_item);echo"</pre>";
if ($_POST["send_login"])
  {
   //daca este add
   if($id_db)
   {
   	$query  ="SELECT * FROM `users` WHERE `id`='".mysql_secure($_POST['id_users'])."' ";
	$result = mysql_query($query);
	$row = mysql_fetch_array($result);
	$_POST['email_select'] = $row['email'];
   }
   else
   {
   	$query  ="SELECT * FROM `users` WHERE `email`='".$_POST['email_select']."' ";
	$result = mysql_query($query);
	$row = mysql_fetch_array($result);
   }
   
	$to      = $_POST['email_select'];
	$subject = 'No Reply: Glemus bonus program';	
	$text = 'Dear Client,<br />
You have become a member of the bonus program launched by Glemus. Please enter your account on  <br />
<a href=http://logisticsmoldova.com/account/login.php > www.logisticsmoldova.com/account </a> to get it automatically activated by typing <br />
your email address : '.$to.' and password : '.$row['pwd'].' . 
 <br />
Thank you for being with Glemus! <br /> <br />
<i>This letter is being sent automatically. Please, do not reply.</i> 
';
	
	
	$message = "Sender – support@glemus.com : <br />\r\n $text";
	$headers = 'From: glemus.com <info@glemus.com>' . "\r\n" ."Content-Type: text/html; charset=utf-8\r\n".
    'X-Mailer: PHP/' . phpversion();
	
	mail($to, $subject, $message, $headers);
	
	
  }

  if ($_POST["send_bonus"])
  {
  
    //daca este add
   if($id_db)
   {
   	$query  ="SELECT * FROM `users` WHERE `id`='".mysql_secure($_POST['id_users'])."' ";
	$result = mysql_query($query);
	$row = mysql_fetch_array($result);
	$_POST['email_select'] = $row['email'];
   }
   else
   {
   	$query  ="SELECT * FROM `users` WHERE `email`='".$_POST['email_select']."' ";
	$result = mysql_query($query);
	$row = mysql_fetch_array($result);
   }   
   //
   
	$to      = $_POST['email_select'];
	$subject = 'No Reply: Glemus bonus program';	
	$text = "Dear Client,<br />
Your bonus account has been updated. To check the status of your account, please, go to  <br />
<a href=http://logisticsmoldova.com/account/login.php > www.logisticsmoldova.com/account </a> and enter : <br />
Email:".$to." 	 <br />
Password:".$row['pwd']."
<br/> <br/>
<i>This letter is being sent automatically. Please, do not reply</i>
";
	$message = "Sender – support@glemus.com : <br />\r\n $text";
	$headers = 'From: glemus.com <info@glemus.com>' . "\r\n" ."Content-Type: text/html; charset=utf-8\r\n".
    'X-Mailer: PHP/' . phpversion();
	
	mail($to, $subject, $message, $headers);
	
  }


?>
